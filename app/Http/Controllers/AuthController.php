<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\System\ActivityLog;
use App\Models\System\LoginAttempt;
use App\Models\System\SecurityEvent;
use App\Models\System\User;
use App\Models\System\UserDevice;
use App\Models\System\UserProfile;
use App\Models\System\UserSession;
use App\Support\ActivityRecorder;
use App\Support\NotificationRecorder;
use App\Support\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $normalizedPhone = $this->normalizePhone($validated['phone']) ?? $validated['phone'];
        if (User::withTrashed()->where('phone', $normalizedPhone)->exists()) {
            throw ValidationException::withMessages(['phone' => __('auth.err_phone_taken')]);
        }

        $user = User::create([
            'company_id' => 1,
            'uuid' => Str::uuid(),
            'name' => $validated['name'],
            'username' => ($validated['name'] ? Str::slug($validated['name']) : 'user') . '-' . Str::random(4),
            'email' => $validated['email'],
            'phone' => $normalizedPhone,
            'password' => Hash::make($validated['password']),
            'type' => 'customer',
            'status' => 'active',
            'locale' => session('locale', 'en'),
            'timezone' => 'Asia/Riyadh',
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'first_name' => $validated['name'],
        ]);

        $ip = $request->ip();
        $ua = $request->userAgent();

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'info',
            'action' => 'user_registered',
            'description' => "User " . ($user->email ?? $user->phone) . " registered as customer",
            'module' => 'auth',
            'ip_address' => $ip,
            'user_agent' => $ua,
        ]);

        LoginAttempt::create([
            'company_id' => 1,
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'attempt_type' => 'login',
            'status' => 'success',
        ]);

        SecurityEvent::create([
            'company_id' => 1,
            'user_id' => $user->id,
            'event_type' => 'suspicious_login',
            'severity' => 'low',
            'description' => "New user registration: " . ($user->email ?? $user->phone),
            'ip_address' => $ip,
            'user_agent' => $ua,
        ]);

        if ($ua) {
            $device = UserDevice::firstOrCreate(
                ['user_id' => $user->id, 'fingerprint' => md5($ua . $ip)],
                [
                    'device_name' => $this->parseDeviceName($ua),
                    'device_type' => $this->parseDeviceType($ua),
                    'device_os' => $this->parseOs($ua),
                    'browser' => $this->parseBrowser($ua),
                    'ip_address' => $ip,
                    'is_trusted' => true,
                    'last_used_at' => now(),
                ]
            );
        }

        UserSession::create([
            'user_id' => $user->id,
            'company_id' => 1,
            'device_id' => $device->id ?? null,
            'session_token_hash' => hash('sha256', session()->getId()),
            'ip_address' => $ip,
            'user_agent' => $ua,
            'is_active' => true,
            'login_at' => now(),
            'last_activity_at' => now(),
            'expires_at' => now()->addDays(30),
        ]);

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        \App\Models\CartItem::mergeSessionCart($user->id);
        \App\Models\Wishlist::mergeSessionWishlist($user->id);

        return response()->json([
            'success' => true,
            'message' => __('auth.register_success'),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'type' => $user->type,
            ],
            'redirect' => locale_url(''),
        ]);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $credential = $validated['credential'];
        $ip = $request->ip();
        $ua = $request->userAgent();

        $phone = $this->normalizePhone($credential);

        $user = User::where('email', $credential)
            ->when($phone, fn($q) => $q->orWhere('phone', $phone))
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            LoginAttempt::create([
                'company_id' => 1,
                'email' => $credential,
                'ip_address' => $ip,
                'user_agent' => $ua,
                'attempt_type' => 'login',
                'status' => 'failure',
                'failure_reason' => 'invalid_credentials',
            ]);

            $failCount = LoginAttempt::where('ip_address', $ip)
                ->where('status', 'failure')
                ->where('created_at', '>=', now()->subMinutes(15))
                ->count();

            if ($failCount >= 5) {
                SecurityEvent::create([
                    'company_id' => 1,
                    'event_type' => 'brute_force',
                    'severity' => 'high',
                    'description' => "Brute force detected from IP: {$ip} ({$failCount} failures in 15min)",
                    'ip_address' => $ip,
                    'user_agent' => $ua,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => __('auth.err_invalid_credentials'),
            ], 422);
        }

        if ($user->status !== 'active') {
            LoginAttempt::create([
                'company_id' => 1,
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $ip,
                'user_agent' => $ua,
                'attempt_type' => 'login',
                'status' => 'failure',
                'failure_reason' => "account_{$user->status}",
            ]);

            return response()->json([
                'success' => false,
                'message' => __('auth.err_account_inactive'),
            ], 403);
        }

        if ($user->two_factor_enabled) {
            return $this->require2fa($user, $request);
        }

        return $this->completeLogin($user, $request);
    }

    public function verify2faLogin(Request $request): JsonResponse
    {
        $userId = (int) $request->session()->get('pending_2fa_user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => __('auth.2fa_session_expired'),
            ], 422);
        }

        $validated = $request->validate([
            'otp' => 'required|string|max:6',
        ]);

        $user = User::find($userId);

        if (!$user || !$user->two_factor_enabled) {
            $request->session()->forget('pending_2fa_user_id');

            return response()->json([
                'success' => false,
                'message' => __('auth.2fa_session_expired'),
            ], 422);
        }

        $cached = \Illuminate\Support\Facades\Cache::get('2fa_login_otp_' . $user->id);

        if (!$cached || !Hash::check($validated['otp'], $cached['otp'])) {
            LoginAttempt::create([
                'company_id' => 1,
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'attempt_type' => '2fa',
                'status' => 'failure',
                'failure_reason' => 'invalid_otp',
            ]);

            return response()->json([
                'success' => false,
                'message' => __('auth.err_invalid_otp'),
            ], 422);
        }

        \Illuminate\Support\Facades\Cache::forget('2fa_login_otp_' . $user->id);
        $request->session()->forget(['pending_2fa_user_id', 'pending_2fa_email']);

        return $this->completeLogin($user, $request);
    }

    public function resend2faLogin(Request $request): JsonResponse
    {
        $userId = (int) $request->session()->get('pending_2fa_user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => __('auth.2fa_session_expired'),
            ], 422);
        }

        $user = User::find($userId);

        if (!$user || !$user->two_factor_enabled || !$user->email) {
            $request->session()->forget('pending_2fa_user_id');

            return response()->json([
                'success' => false,
                'message' => __('auth.2fa_session_expired'),
            ], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        \Illuminate\Support\Facades\Cache::put(
            '2fa_login_otp_' . $user->id,
            ['otp' => Hash::make($otp)],
            now()->addMinutes(10)
        );

        $user->notify(new \App\Notifications\TwoFactorOtp($otp));

        return response()->json([
            'success' => true,
            'message' => __('auth.2fa_otp_sent'),
        ]);
    }

    protected function require2fa(User $user, Request $request): JsonResponse
    {
        if (!$user->email) {
            LoginAttempt::create([
                'company_id' => 1,
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'attempt_type' => '2fa',
                'status' => 'failure',
                'failure_reason' => 'no_email_for_2fa',
            ]);

            return response()->json([
                'success' => false,
                'message' => __('account.2fa_no_email_msg'),
            ], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        \Illuminate\Support\Facades\Cache::put(
            '2fa_login_otp_' . $user->id,
            ['otp' => Hash::make($otp)],
            now()->addMinutes(10)
        );

        $user->notify(new \App\Notifications\TwoFactorOtp($otp));

        $request->session()->put('pending_2fa_user_id', $user->id);
        $request->session()->put('pending_2fa_email', $user->email);

        LoginAttempt::create([
            'company_id' => 1,
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'attempt_type' => '2fa',
            'status' => 'success',
            'failure_reason' => 'otp_sent',
        ]);

        return response()->json([
            'success' => true,
            'two_factor_required' => true,
            'message' => __('auth.2fa_otp_sent'),
            'sent_to' => $this->maskEmail($user->email),
        ]);
    }

    protected function completeLogin(User $user, Request $request): JsonResponse
    {
        $ip = $request->ip();
        $ua = $request->userAgent();

        LoginAttempt::create([
            'company_id' => 1,
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'attempt_type' => 'login',
            'status' => 'success',
        ]);

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
            'last_user_agent' => $ua,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'info',
            'action' => 'user_logged_in',
            'description' => "User {$user->email} logged in",
            'module' => 'auth',
            'ip_address' => $ip,
            'user_agent' => $ua,
        ]);

        if ($ua) {
            $device = UserDevice::firstOrCreate(
                ['user_id' => $user->id, 'fingerprint' => md5($ua . $ip)],
                [
                    'device_name' => $this->parseDeviceName($ua),
                    'device_type' => $this->parseDeviceType($ua),
                    'device_os' => $this->parseOs($ua),
                    'browser' => $this->parseBrowser($ua),
                    'ip_address' => $ip,
                    'is_trusted' => false,
                    'last_used_at' => now(),
                ]
            );

            if (!$device->wasRecentlyCreated) {
                $device->update(['last_used_at' => now(), 'ip_address' => $ip]);
            } else {
                app(ActivityRecorder::class)->security(
                    $user->id,
                    'new_device_detected',
                    "New device detected for {$user->email}",
                    'medium',
                    [
                        'device_name' => $device->device_name,
                        'device_type' => $device->device_type,
                        'device_os' => $device->device_os,
                        'browser' => $device->browser,
                        'device_id' => $device->id,
                    ],
                    $ip,
                    $ua
                );
            }
        }

        UserSession::create([
            'user_id' => $user->id,
            'company_id' => 1,
            'device_id' => $device->id ?? null,
            'session_token_hash' => hash('sha256', session()->getId()),
            'ip_address' => $ip,
            'user_agent' => $ua,
            'is_active' => true,
            'login_at' => now(),
            'last_activity_at' => now(),
            'expires_at' => now()->addDays(30),
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        \App\Models\CartItem::mergeSessionCart($user->id);
        \App\Models\Wishlist::mergeSessionWishlist($user->id);

        return response()->json([
            'success' => true,
            'message' => __('auth.login_success'),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'type' => $user->type,
            ],
            'redirect' => locale_url(''),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();

        if ($user) {
            UserSession::where('user_id', $user->id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'logout_at' => now(),
                ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'log_type' => 'info',
                'action' => 'user_logged_out',
                'description' => "User {$user->email} logged out",
                'module' => 'auth',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::guard('web')->logout();
        $request->session()->forget(['cart', 'wishlist', 'pending_2fa_user_id', 'pending_2fa_email']);
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => __('auth.logout_success'),
            'redirect' => locale_url(''),
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            return response()->json([
                'authenticated' => false,
                'user' => null,
            ]);
        }

        $profile = $user->profile;

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'type' => $user->type,
                'is_super_admin' => $user->is_super_admin,
                'avatar' => $user->avatar,
                'gender' => $profile?->gender,
                'date_of_birth' => $profile?->date_of_birth,
                'two_factor_enabled' => $user->two_factor_enabled,
                'phone_verified_at' => $user->phone_verified_at,
                'email_verified_at' => $user->email_verified_at,
                'metadata' => $user->metadata,
            ],
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:' . User::class . ',email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|in:male,female,other',
            'age' => 'nullable|integer|min:1|max:150',
            'disable_2fa' => 'nullable|boolean',
        ]);

        $emailChanged = array_key_exists('email', $validated) && $validated['email'] !== $user->email;

        if ($emailChanged && $user->two_factor_enabled && !$request->boolean('disable_2fa')) {
            return response()->json([
                'success' => false,
                'message' => __('account.email_change_requires_verification'),
            ], 422);
        }

        $phoneChanged = false;
        if (array_key_exists('phone', $validated) && !empty(trim((string) $validated['phone']))) {
            $newPhone = trim((string) $validated['phone']);
            $normalized = $this->normalizePhone($newPhone) ?? $newPhone;

            if (User::where('phone', $normalized)->where('id', '!=', $user->id)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => __('account.phone_taken'),
                ], 422);
            }

            if ($normalized !== $user->phone) {
                $user->phone = $normalized;
                $user->phone_verified_at = null;
                $phoneChanged = true;

                \Illuminate\Support\Facades\Cache::forget('phone_verify_' . $user->id);
                \Illuminate\Support\Facades\Cache::forget('phone_verify_state_' . $user->id);
            }
        }

        $oldPhone = $user->phone;
        $user->update([
            'name' => $validated['name'] ?? $user->name,
            'email' => $validated['email'] ?? $user->email,
            'phone' => $phoneChanged ? $user->phone : $user->phone,
            'phone_verified_at' => $phoneChanged ? $user->phone_verified_at : $user->phone_verified_at,
        ]);

        $recorder = app(ActivityRecorder::class);
        if (array_key_exists('name', $validated)) {
            $recorder->auditChange(
                $user->id,
                'users',
                $user->id,
                'name',
                $user->getOriginal('name'),
                $validated['name'],
                'Name updated'
            );
        }
        if ($phoneChanged) {
            $recorder->security(
                $user->id,
                'phone_changed',
                "Phone changed from {$oldPhone} to {$user->phone}",
                'high',
                ['old_phone' => $oldPhone, 'new_phone' => $user->phone],
                $request->ip(),
                $request->userAgent()
            );
            $recorder->auditChange(
                $user->id,
                'users',
                $user->id,
                'phone',
                $oldPhone,
                $user->phone,
                'Phone updated (re-verification required)'
            );
        }
        if ($emailChanged) {
            $recorder->security(
                $user->id,
                'email_changed',
                "Email for {$user->email} changed to {$validated['email']}",
                'high',
                ['old_email' => $user->getOriginal('email'), 'new_email' => $validated['email']],
                $request->ip(),
                $request->userAgent()
            );
            $recorder->auditChange(
                $user->id,
                'users',
                $user->id,
                'email',
                $user->getOriginal('email'),
                $validated['email'],
                'Email updated'
            );
        }

        if ($request->boolean('disable_2fa') && $user->two_factor_enabled) {
            $user->two_factor_enabled = false;
            $user->save();

            $recorder = app(ActivityRecorder::class);
            $recorder->security(
                $user->id,
                '2fa_disabled',
                "Two-factor authentication disabled for {$user->email} due to email change",
                'high',
                [],
                $request->ip(),
                $request->userAgent()
            );
            $recorder->auditChange(
                $user->id,
                'users',
                $user->id,
                'two_factor_enabled',
                true,
                false,
                '2FA disabled due to email change'
            );

            ActivityLog::create([
                'user_id' => $user->id,
                'log_type' => 'warning',
                'action' => '2fa_disabled',
                'description' => "User {$user->email} disabled two-factor authentication due to email change",
                'module' => 'profile',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        $profile = $user->profile;
        if ($profile) {
            $profileData = [];
            if (array_key_exists('gender', $validated)) {
                $profileData['gender'] = $validated['gender'];
            }
            if (array_key_exists('age', $validated) && $validated['age']) {
                $profileData['date_of_birth'] = now()->subYears((int) $validated['age'])->format('Y-m-d');
            }
            if (!empty($profileData)) {
                $profile->update($profileData);
            }
        }

        if ($request->has('email_notifications') || $request->has('sms_notifications')) {
            $metadata = $user->metadata ?? [];
            if ($request->has('email_notifications')) {
                $metadata['email_notifications'] = (bool) $request->input('email_notifications');
            }
            if ($request->has('sms_notifications')) {
                $metadata['sms_notifications'] = (bool) $request->input('sms_notifications');
            }
            $user->update(['metadata' => $metadata]);
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'info',
            'action' => 'profile_updated',
            'description' => "User {$user->email} updated their profile",
            'module' => 'profile',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('account.profile_updated'),
            'phone' => $user->phone,
            'phone_verified' => (bool) $user->phone_verified_at,
        ]);
    }

    public function deleteAccount(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => __('account.err_wrong_password'),
            ], 422);
        }

        Auth::guard('web')->logout();
        $request->session()->forget(['cart', 'wishlist', 'pending_2fa_user_id', 'pending_2fa_email']);
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        $ts = now()->timestamp;
        $deletedEmail = $user->email;
        $user->update([
            'email' => 'deleted_' . $ts . '_' . $user->id . '@deleted.local',
            'phone' => null,
            'username' => null,
            'name' => 'Deleted User',
        ]);

        app(ActivityRecorder::class)->security(
            $user->id,
            'account_deleted',
            "User account deleted: {$deletedEmail}",
            'high',
            ['deleted_at' => now()->toDateTimeString()],
            $request->ip(),
            $request->userAgent()
        );

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => __('account.deleted'),
        ]);
    }

    public function sendResetLink(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::broker()->sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            $user = User::where('email', $request->input('email'))->first();
            if ($user) {
                app(ActivityRecorder::class)->security(
                    $user->id,
                    'password_reset_requested',
                    "Password reset link requested for {$user->email}",
                    'medium',
                    [],
                    $request->ip(),
                    $request->userAgent()
                );
            }

            return response()->json(['success' => true, 'message' => __(Password::RESET_LINK_SENT)]);
        }

        $message = $status === Password::INVALID_USER
            ? __('auth.err_email_not_found')
            : __($status);

        return response()->json(['success' => false, 'message' => $message], 422);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'otp' => 'nullable|string|max:6',
        ]);

        $otp = $request->input('otp');

        if ($otp) {
            $cached = \Illuminate\Support\Facades\Cache::get('pwd_reset_otp_' . md5($request->input('email')));
            if (!$cached || !Hash::check($otp, $cached['otp'])) {
                return response()->json(['success' => false, 'message' => __('auth.err_invalid_otp')], 422);
            }
        }

        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            \Illuminate\Support\Facades\Cache::forget('pwd_reset_otp_' . md5($request->input('email')));

            $user = User::where('email', $request->input('email'))->first();
            if ($user) {
                $recorder = app(ActivityRecorder::class);
                $recorder->security(
                    $user->id,
                    'password_reset_completed',
                    "Password was reset for {$user->email}",
                    'low',
                    [],
                    $request->ip(),
                    $request->userAgent()
                );
                $recorder->activity(
                    $user->id,
                    'password_reset_completed',
                    "User {$user->email} reset their password via link",
                    'auth'
                );
                $recorder->auditChange(
                    $user->id,
                    'users',
                    $user->id,
                    'password',
                    null,
                    null,
                    'Password reset by user via link'
                );
            }

            return response()->json(['success' => true, 'message' => __(Password::PASSWORD_RESET)]);
        }

        $message = match ($status) {
            Password::INVALID_USER => __('auth.err_email_not_found'),
            Password::INVALID_TOKEN => __('auth.err_invalid_token'),
            default => __($status),
        };

        return response()->json(['success' => false, 'message' => $message], 422);
    }

    public function showResetForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        $locale = $request->query('locale');
        if (in_array($locale, ['en', 'ar'])) {
            app()->setLocale($locale);
            session(['locale' => $locale, 'dir' => $locale === 'ar' ? 'rtl' : 'ltr']);
        }

        if (!$token || !$email) {
            return view('auth.reset-password', [
                'valid' => false,
                'error' => __('auth.err_invalid_link'),
                'email' => '',
                'token' => '',
            ]);
        }

        $user = \App\Models\System\User::where('email', $email)->first();

        if (!$user || !Password::broker()->tokenExists($user, $token)) {
            return view('auth.reset-password', [
                'valid' => false,
                'error' => __('auth.err_invalid_token'),
                'email' => '',
                'token' => '',
            ]);
        }

        return view('auth.reset-password', [
            'valid' => true,
            'email' => $email,
            'token' => $token,
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required|string',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => __('account.err_current_password'),
            ], 422);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        $recorder = app(ActivityRecorder::class);
        $recorder->security(
            $user->id,
            'password_changed',
            "User {$user->email} changed their password",
            'medium',
            [],
            $request->ip(),
            $request->userAgent()
        );
        $recorder->auditChange(
            $user->id,
            'users',
            $user->id,
            'password',
            null,
            null,
            'Password changed by user'
        );

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'info',
            'action' => 'password_changed',
            'description' => "User {$user->email} changed their password",
            'module' => 'profile',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('account.password_changed'),
        ]);
    }

    public function send2faOtp(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        if (!$user->email) {
            return response()->json(['success' => false, 'message' => __('account.2fa_no_email_msg')], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        \Illuminate\Support\Facades\Cache::put(
            '2fa_otp_' . $user->id,
            ['otp' => Hash::make($otp)],
            now()->addMinutes(10)
        );

        $user->notify(new \App\Notifications\TwoFactorOtp($otp));

        return response()->json([
            'success' => true,
            'message' => __('account.2fa_otp_sent'),
        ]);
    }

    public function confirm2fa(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'otp' => 'required|string|max:6',
            'mode' => 'sometimes|in:enable,disable',
        ]);

        $mode = $validated['mode'] ?? 'enable';

        $cached = \Illuminate\Support\Facades\Cache::get('2fa_otp_' . $user->id);
        if (!$cached || !Hash::check($validated['otp'], $cached['otp'])) {
            return response()->json([
                'success' => false,
                'message' => __('account.2fa_wrong_otp'),
            ], 422);
        }

        \Illuminate\Support\Facades\Cache::forget('2fa_otp_' . $user->id);

        if ($mode === 'disable') {
            $user->two_factor_enabled = false;
            $user->save();

            $recorder = app(ActivityRecorder::class);
            $recorder->security(
                $user->id,
                '2fa_disabled',
                "Two-factor authentication disabled for {$user->email}",
                'high',
                [],
                $request->ip(),
                $request->userAgent()
            );
            $recorder->auditChange(
                $user->id,
                'users',
                $user->id,
                'two_factor_enabled',
                true,
                false,
                '2FA disabled'
            );

            ActivityLog::create([
                'user_id' => $user->id,
                'log_type' => 'warning',
                'action' => '2fa_disabled',
                'description' => "User {$user->email} disabled two-factor authentication",
                'module' => 'profile',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => __('account.2fa_disabled'),
            ]);
        }

        $user->two_factor_enabled = true;
        $user->save();

        $recorder = app(ActivityRecorder::class);
        $recorder->security(
            $user->id,
            '2fa_enabled',
            "Two-factor authentication enabled for {$user->email}",
            'high',
            [],
            $request->ip(),
            $request->userAgent()
        );
        $recorder->auditChange(
            $user->id,
            'users',
            $user->id,
            'two_factor_enabled',
            false,
            true,
            '2FA enabled'
        );

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'warning',
            'action' => '2fa_enabled',
            'description' => "User {$user->email} enabled two-factor authentication",
            'module' => 'profile',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('account.2fa_enabled'),
        ]);
    }

    public function disable2fa(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $user->two_factor_enabled = false;
        $user->save();

        $recorder = app(ActivityRecorder::class);
        $recorder->security(
            $user->id,
            '2fa_disabled',
            "Two-factor authentication disabled for {$user->email}",
            'high',
            [],
            $request->ip(),
            $request->userAgent()
        );
        $recorder->auditChange(
            $user->id,
            'users',
            $user->id,
            'two_factor_enabled',
            true,
            false,
            '2FA disabled'
        );

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'warning',
            'action' => '2fa_disabled',
            'description' => "User {$user->email} disabled two-factor authentication",
            'module' => 'profile',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('account.2fa_disabled'),
        ]);
    }

    public function sendEmailVerifyOtp(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:' . User::class . ',email,' . $user->id,
        ]);

        $email = $validated['email'];
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        \Illuminate\Support\Facades\Cache::put(
            'email_verify_' . $user->id,
            ['otp' => Hash::make($otp), 'email' => $email],
            now()->addMinutes(10)
        );

        Mail::send('emails.email-verify-otp', [
            'name' => $user->name,
            'otp' => $otp,
            'appName' => config('app.name'),
        ], function ($message) use ($email) {
            $message->to($email)->subject(__('email.subject.verify', ['app' => config('app.name')]));
        });

        app(NotificationRecorder::class)->record(
            $user->id,
            'email_verification',
            NotificationRecorder::CHANNEL_EMAIL,
            'Email verification OTP sent to ' . $email . '.',
            'Email Verification',
            ['subject' => __('email.subject.verify', ['app' => config('app.name')])]
        );

        return response()->json([
            'success' => true,
            'message' => __('account.email_verify_otp_sent'),
        ]);
    }

    public function confirmEmailVerify(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'otp' => 'required|string|max:6',
        ]);

        $cached = \Illuminate\Support\Facades\Cache::get('email_verify_' . $user->id);
        if (!$cached || !Hash::check($validated['otp'], $cached['otp'])) {
            return response()->json([
                'success' => false,
                'message' => __('account.email_verify_wrong_otp'),
            ], 422);
        }

        $email = $cached['email'];
        \Illuminate\Support\Facades\Cache::forget('email_verify_' . $user->id);

        $oldEmail = $user->email;
        $user->email = $email;
        $user->email_verified_at = now();
        $user->save();

        $recorder = app(ActivityRecorder::class);
        $recorder->security(
            $user->id,
            'email_changed',
            "Email changed from {$oldEmail} to {$email} after OTP verification",
            'high',
            ['old_email' => $oldEmail, 'new_email' => $email],
            $request->ip(),
            $request->userAgent()
        );
        $recorder->auditChange(
            $user->id,
            'users',
            $user->id,
            'email',
            $oldEmail,
            $email,
            'Email changed via OTP verification'
        );

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'info',
            'action' => 'email_verified',
            'description' => "User {$user->email} verified their email via OTP",
            'module' => 'profile',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('account.email_verified'),
        ]);
    }

    // ── Phone verification ──

    private function maskPhone(string $phone): string
    {
        $cleaned = preg_replace('/[^0-9+]/', '', $phone);
        $digits = preg_replace('/[^0-9]/', '', $cleaned);
        if (strlen($digits) < 6) return $phone;
        $prefix = str_starts_with($digits, '966') ? '+966' : '';
        $local = str_starts_with($digits, '966') ? substr($digits, 3) : $digits;
        return $prefix . substr($local, 0, 3) . '****' . substr($local, -3);
    }

    private function humanizeDuration(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secondsLeft = $seconds % 60;

        $parts = [];
        if ($hours > 0) {
            $parts[] = $hours . ' ' . __($hours === 1 ? 'time.hour' : 'time.hours');
        }
        if ($minutes > 0) {
            $parts[] = $minutes . ' ' . __($minutes === 1 ? 'time.minute' : 'time.minutes');
        }
        if ($secondsLeft > 0 || empty($parts)) {
            $parts[] = $secondsLeft . ' ' . __($secondsLeft === 1 ? 'time.second' : 'time.seconds');
        }

        return implode(' ', $parts);
    }

    public function sendPhoneVerifyOtp(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        if (!$user->phone) {
            return response()->json([
                'success' => false,
                'message' => __('account.phone_missing'),
            ], 422);
        }

        $now = time();
        $stateKey = 'phone_verify_state_' . $user->id;
        $state = \Illuminate\Support\Facades\Cache::get($stateKey) ?? ['count' => 0, 'last_sent_at' => null, 'blocked_until' => null];

        $blockedUntil = $state['blocked_until'] ?? null;
        if ($blockedUntil && $now < $blockedUntil) {
            return response()->json([
                'success' => false,
                'message' => str_replace('{time}', $this->humanizeDuration($blockedUntil - $now), __('account.phone_wait_blocked')),
                'blocked_for' => $blockedUntil - $now,
            ], 422);
        }
        if ($blockedUntil && $now >= $blockedUntil) {
            $state = ['count' => 0, 'last_sent_at' => null, 'blocked_until' => null];
        }

        $lastSentAt = $state['last_sent_at'] ?? null;
        if ($lastSentAt && $now - $lastSentAt < 120) {
            $wait = 120 - ($now - $lastSentAt);
            return response()->json([
                'success' => false,
                'message' => str_replace('{time}', $this->humanizeDuration($wait), __('account.phone_wait_cooldown')),
                'resend_after' => $wait,
            ], 422);
        }

        if (($state['count'] ?? 0) >= 3) {
            $state['blocked_until'] = $now + (8 * 3600);
            \Illuminate\Support\Facades\Cache::put($stateKey, $state, now()->addHours(9));

            return response()->json([
                'success' => false,
                'message' => str_replace('{time}', $this->humanizeDuration(8 * 3600), __('account.phone_wait_blocked')),
                'blocked_for' => 8 * 3600,
            ], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $locale = session('locale', 'en');
        $message = $locale === 'ar'
            ? "عميلنا العزيز، لتأكيد رقمك استخدم الرمز: {$otp}"
            : "Dear customer, verify your number with code: {$otp}";

        $smsSuccess = false;
        $smsResult = null;
        if ((bool) config('services.msgat.enabled')) {
            $smsResult = app(SmsService::class)->send($user->phone, $message);
            $smsSuccess = $smsResult['success'];

            app(NotificationRecorder::class)->record(
                $user->id,
                'phone_verification',
                NotificationRecorder::CHANNEL_SMS,
                'Phone verification OTP sent to ' . $user->phone,
                'Phone Verification',
                ['phone' => $user->phone, 'sms_sent' => $smsSuccess, 'gateway' => $smsResult['message'] ?? null]
            );

            if (!$smsSuccess) {
                return response()->json([
                    'success' => false,
                    'message' => __('checkout.phone_verify_failed'),
                    'gateway_message' => $smsResult['message'] ?? null,
                    'gateway_code' => $smsResult['code'] ?? null,
                ], 422);
            }
        }

        \Illuminate\Support\Facades\Cache::put(
            'phone_verify_' . $user->id,
            ['otp' => Hash::make($otp), 'phone' => $user->phone, 'expires_at' => $now + (3 * 60)],
            now()->addMinutes(3)
        );

        $state['count'] = ($state['count'] ?? 0) + 1;
        $state['last_sent_at'] = $now;
        \Illuminate\Support\Facades\Cache::put($stateKey, $state, now()->addHours(9));

        $resp = [
            'success' => true,
            'message' => __('account.phone_verify_otp_sent'),
            'phone' => $this->maskPhone($user->phone),
            'resend_after' => 120,
        ];

        if (!(bool) config('services.msgat.enabled')) {
            $resp['dev_otp'] = $otp;
        }

        return response()->json($resp);
    }

    public function confirmPhoneVerify(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'otp' => 'required|string|max:6',
        ]);

        $now = time();
        $cached = \Illuminate\Support\Facades\Cache::get('phone_verify_' . $user->id);
        if (!$cached || ($cached['expires_at'] ?? 0) < $now) {
            \Illuminate\Support\Facades\Cache::forget('phone_verify_' . $user->id);
            return response()->json([
                'success' => false,
                'message' => __('account.phone_otp_expired'),
            ], 422);
        }

        if (!Hash::check($validated['otp'], $cached['otp']) || ($cached['phone'] ?? null) !== $user->phone) {
            return response()->json([
                'success' => false,
                'message' => __('account.phone_verify_wrong_otp'),
            ], 422);
        }

        \Illuminate\Support\Facades\Cache::forget('phone_verify_' . $user->id);
        \Illuminate\Support\Facades\Cache::forget('phone_verify_state_' . $user->id);

        $user->phone_verified_at = now();
        $user->save();

        $recorder = app(ActivityRecorder::class);
        $recorder->security(
            $user->id,
            'phone_verified',
            "Phone {$user->phone} verified via OTP",
            'medium',
            ['phone' => $user->phone],
            $request->ip(),
            $request->userAgent()
        );
        $recorder->auditChange(
            $user->id,
            'users',
            $user->id,
            'phone_verified_at',
            null,
            now()->toDateTimeString(),
            'Phone verified via OTP'
        );

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'info',
            'action' => 'phone_verified',
            'description' => "User {$user->phone} verified their phone via OTP",
            'module' => 'profile',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('account.phone_verified'),
        ]);
    }

    public function getSessions(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $currentHash = hash('sha256', session()->getId());
        $sessions = $user->sessions()
            ->with('device')
            ->where('is_active', true)
            ->orderBy('last_activity_at', 'desc')
            ->get()
            ->map(function ($s) use ($currentHash) {
                return [
                    'id' => $s->id,
                    'is_current' => $s->session_token_hash === $currentHash,
                    'device_name' => $s->device?->device_name ?? 'Unknown Device',
                    'device_type' => $s->device?->device_type ?? 'desktop',
                    'browser' => $s->device?->browser ?? 'Unknown',
                    'os' => $s->device?->device_os ?? 'Unknown',
                    'ip' => $s->ip_address,
                    'city' => $s->location_city,
                    'last_active' => $s->last_activity_at?->diffForHumans(),
                    'logged_in' => $s->login_at?->diffForHumans(),
                ];
            });

        return response()->json(['success' => true, 'sessions' => $sessions]);
    }

    public function logoutAllSessions(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $currentHash = hash('sha256', session()->getId());

        $count = $user->sessions()
            ->where('is_active', true)
            ->where('session_token_hash', '!=', $currentHash)
            ->update([
                'is_active' => false,
                'logout_at' => now(),
            ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'warning',
            'action' => 'logout_all_sessions',
            'description' => "User {$user->email} logged out all other sessions ({$count} sessions)",
            'module' => 'profile',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('account.logged_out_other_sessions'),
            'count' => $count,
        ]);
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);
        $name = $parts[0];
        $visible = $name === '' ? '' : $name[0];
        $masked = $name === '' ? '' : $visible . str_repeat('*', max(strlen($name) - 1, 0));

        return $masked . '@' . ($parts[1] ?? '');
    }

    private function normalizePhone(string $input): ?string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $input);
        if (strlen($cleaned) < 9) return null;
        if (strlen($cleaned) > 15) return null;
        if (str_starts_with($cleaned, '966')) $cleaned = substr($cleaned, 3);
        $cleaned = ltrim($cleaned, '0');
        return '+966' . $cleaned;
    }

    private function parseDeviceName(string $ua): string
    {
        if (preg_match('/iPhone/', $ua)) return 'iPhone';
        if (preg_match('/Android/', $ua)) return 'Android Device';
        if (preg_match('/Windows/', $ua)) return 'Windows PC';
        if (preg_match('/Macintosh/', $ua)) return 'Mac';
        if (preg_match('/Linux/', $ua)) return 'Linux Device';
        return 'Unknown Device';
    }

    private function parseDeviceType(string $ua): string
    {
        if (preg_match('/Mobile|Android|iPhone/', $ua)) return 'mobile';
        if (preg_match('/Tablet|iPad/', $ua)) return 'tablet';
        return 'desktop';
    }

    private function parseOs(string $ua): string
    {
        if (preg_match('/Windows NT 10/', $ua)) return 'Windows 10';
        if (preg_match('/Windows NT 11/', $ua)) return 'Windows 11';
        if (preg_match('/Mac OS X/', $ua)) return 'macOS';
        if (preg_match('/Android/', $ua)) return 'Android';
        if (preg_match('/iPhone/', $ua)) return 'iOS';
        if (preg_match('/Linux/', $ua)) return 'Linux';
        return 'Unknown OS';
    }

    private function parseBrowser(string $ua): string
    {
        if (preg_match('/Edg/', $ua)) return 'Edge';
        if (preg_match('/Chrome/', $ua)) return 'Chrome';
        if (preg_match('/Firefox/', $ua)) return 'Firefox';
        if (preg_match('/Safari/', $ua)) return 'Safari';
        if (preg_match('/Opera/', $ua)) return 'Opera';
        return 'Unknown Browser';
    }
}
