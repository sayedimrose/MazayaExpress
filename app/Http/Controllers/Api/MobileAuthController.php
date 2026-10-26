<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Wishlist;
use App\Models\System\ActivityLog;
use App\Models\System\LoginAttempt;
use App\Models\System\SecurityEvent;
use App\Models\System\User;
use App\Notifications\TwoFactorOtp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Mobile auth — same rules as the website AuthController
 * (email/phone + password, 2FA OTP when enabled) but returns API tokens
 * instead of a browser session, so the app can stay signed in.
 */
class MobileAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'credential' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $credential = trim($validated['credential']);
        $ip = $request->ip();
        $ua = $request->userAgent();
        $phone = $this->normalizePhone($credential);

        $user = User::where('email', $credential)
            ->when($phone, fn ($q) => $q->orWhere('phone', $phone))
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            $this->logAttempt($user?->id, $credential, $ip, $ua, 'failure', 'invalid_credentials');
            $this->guardBruteForce($ip, $ua);

            return response()->json([
                'success' => false,
                'message' => __('auth.err_invalid_credentials'),
            ], 422);
        }

        if ($user->status !== 'active') {
            $this->logAttempt($user->id, (string) $user->email, $ip, $ua, 'failure', "account_{$user->status}");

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

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6'],
            'password_confirmation' => ['required', 'same:password'],
            'name' => ['nullable', 'string', 'max:190'],
            'email' => ['nullable', 'email', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $normalizedPhone = $this->normalizePhone($validated['phone']) ?? trim($validated['phone']);

        if (User::withTrashed()->where('phone', $normalizedPhone)->exists()) {
            return response()->json([
                'success' => false,
                'message' => __('auth.err_phone_taken'),
            ], 422);
        }

        $email = !empty($validated['email']) ? $validated['email'] : null;
        if ($email && User::withTrashed()->where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => __('auth.err_email_taken'),
            ], 422);
        }

        $name = trim((string) ($validated['name'] ?? ''));

        $user = User::create([
            'company_id' => 1,
            'uuid' => Str::uuid(),
            'name' => $name,
            'username' => ($name !== '' ? Str::slug($name) : 'user') . '-' . Str::random(4),
            'email' => $email,
            'phone' => $normalizedPhone,
            'password' => Hash::make($validated['password']),
            'type' => 'customer',
            'status' => 'active',
            'locale' => 'en',
            'timezone' => 'Asia/Riyadh',
        ]);

        try {
            \App\Models\UserProfile::create(['user_id' => $user->id, 'first_name' => $name]);
        } catch (\Throwable $e) {
            // profile is optional
        }

        $this->logAttempt($user->id, (string) ($email ?: $user->phone), $request->ip(), $request->userAgent(), 'success', null, 'register');

        return $this->completeLogin($user, $request);
    }

    public function verify2fa(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pending_id' => ['required', 'string'],
            'otp' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $pending = Cache::get('mobile_2fa_' . $validated['pending_id']);

        if (!$pending || ($pending['otp'] ?? null) === null) {
            return response()->json([
                'success' => false,
                'message' => __('auth.2fa_session_expired'),
            ], 422);
        }

        if (!Hash::check($validated['otp'], (string) $pending['otp'])) {
            $this->logAttempt((int) $pending['user_id'], null, $request->ip(), $request->userAgent(), 'failure', 'invalid_otp');

            return response()->json([
                'success' => false,
                'message' => __('auth.err_invalid_otp'),
            ], 422);
        }

        Cache::forget('mobile_2fa_' . $validated['pending_id']);

        $user = User::find((int) $pending['user_id']);

        if (!$user || $user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => __('auth.err_account_inactive'),
            ], 403);
        }

        return $this->completeLogin($user, $request);
    }

    public function resend2fa(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pending_id' => ['required', 'string'],
        ]);

        $pending = Cache::get('mobile_2fa_' . $validated['pending_id']);

        if (!$pending) {
            return response()->json([
                'success' => false,
                'message' => __('auth.2fa_session_expired'),
            ], 422);
        }

        $user = User::find((int) $pending['user_id']);

        if (!$user || !$user->email) {
            return response()->json([
                'success' => false,
                'message' => __('account.2fa_no_email_msg'),
            ], 422);
        }

        return $this->require2fa($user, $request, (string) $validated['pending_id']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'user' => $this->userPayload($request->user()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            $this->logActivity($user, 'user_logged_out', $request);
            $user->currentAccessToken()?->delete();
        }

        return response()->json([
            'success' => true,
            'message' => __('auth.logout_success'),
        ]);
    }

    public function sendPhoneVerifyOtp(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }
        if (!$user->phone) {
            return response()->json(['success' => false, 'message' => __('account.phone_missing')], 422);
        }

        $now = time();
        $stateKey = 'phone_verify_state_' . $user->id;
        $state = Cache::get($stateKey) ?? ['count' => 0, 'last_sent_at' => null, 'blocked_until' => null];

        if (($state['blocked_until'] ?? null) && $now < $state['blocked_until']) {
            return response()->json(['success' => false, 'message' => __('account.phone_wait_blocked'), 'blocked_for' => $state['blocked_until'] - $now], 429);
        }
        if (($state['last_sent_at'] ?? null) && $now - $state['last_sent_at'] < 120) {
            return response()->json(['success' => false, 'message' => __('account.phone_wait_cooldown'), 'resend_after' => 120 - ($now - $state['last_sent_at'])], 429);
        }
        if (($state['count'] ?? 0) >= 3) {
            $state['blocked_until'] = $now + (8 * 3600);
            Cache::put($stateKey, $state, now()->addHours(9));
            return response()->json(['success' => false, 'message' => __('account.phone_wait_blocked'), 'blocked_for' => 8 * 3600], 429);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $message = "Dear customer, verify your number with code: {$otp}";

        $smsSent = false;
        if ((bool) config('services.msgat.enabled')) {
            try {
                $sms = app(\App\Support\SmsService::class)->send($user->phone, $message);
                $smsSent = (bool) ($sms['success'] ?? false);
            } catch (\Throwable $e) {
                $smsSent = false;
            }
        }

        Cache::put('phone_verify_' . $user->id, [
            'otp' => Hash::make($otp),
            'phone' => $user->phone,
            'expires_at' => $now + (3 * 60),
        ], now()->addMinutes(3));

        $state['count'] = ($state['count'] ?? 0) + 1;
        $state['last_sent_at'] = $now;
        Cache::put($stateKey, $state, now()->addHours(9));

        $resp = [
            'success' => true,
            'message' => __('account.phone_verify_otp_sent'),
            'phone' => $this->maskPhone($user->phone),
            'resend_after' => 120,
        ];
        if (!$smsSent || app()->environment('local')) {
            $resp['dev_otp'] = $otp;
        }

        return response()->json($resp);
    }

    public function confirmPhoneVerify(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate(['otp' => ['required', 'string', 'max:6']]);

        $now = time();
        $cached = Cache::get('phone_verify_' . $user->id);
        if (!$cached || ($cached['expires_at'] ?? 0) < $now) {
            Cache::forget('phone_verify_' . $user->id);
            return response()->json(['success' => false, 'message' => __('account.phone_otp_expired')], 422);
        }
        if (!Hash::check($validated['otp'], $cached['otp']) || ($cached['phone'] ?? null) !== $user->phone) {
            return response()->json(['success' => false, 'message' => __('account.phone_verify_wrong_otp')], 422);
        }

        Cache::forget('phone_verify_' . $user->id);
        Cache::forget('phone_verify_state_' . $user->id);

        $user->phone_verified_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => __('account.phone_verified'),
            'user' => $this->userPayload($user),
        ]);
    }

    protected function maskPhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) < 6) return $phone;
        return substr($digits, 0, 3) . str_repeat('*', strlen($digits) - 6) . substr($digits, -3);
    }

    public function sendEmailVerifyOtp(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $email = $validated['email'];
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put('email_verify_' . $user->id, ['otp' => Hash::make($otp), 'email' => $email], now()->addMinutes(10));

        try {
            \Illuminate\Support\Facades\Mail::send('emails.email-verify-otp', [
                'name' => $user->name,
                'otp' => $otp,
                'appName' => config('app.name'),
            ], function ($message) use ($email) {
                $message->to($email)->subject(__('email.subject.verify', ['app' => config('app.name')]));
            });
        } catch (\Throwable $e) {
            // ignore mail failures in dev; dev_otp is returned below
        }

        $resp = [
            'success' => true,
            'message' => __('account.email_verify_otp_sent'),
        ];
        if (app()->environment('local')) {
            $resp['dev_otp'] = $otp;
        }

        return response()->json($resp);
    }

    public function confirmEmailVerify(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate(['otp' => ['required', 'string', 'max:6']]);

        $cached = Cache::get('email_verify_' . $user->id);
        if (!$cached || !Hash::check($validated['otp'], $cached['otp'])) {
            return response()->json(['success' => false, 'message' => __('account.email_verify_wrong_otp')], 422);
        }

        $email = $cached['email'];
        Cache::forget('email_verify_' . $user->id);

        $user->email = $email;
        $user->email_verified_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => __('account.email_verified'),
            'user' => $this->userPayload($user),
        ]);
    }

    protected function require2fa(User $user, Request $request, ?string $pendingId = null): JsonResponse
    {
        if (!$user->email) {
            return response()->json([
                'success' => false,
                'message' => __('account.2fa_no_email_msg'),
            ], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put(
            '2fa_login_otp_' . $user->id,
            ['otp' => Hash::make($otp)],
            now()->addMinutes(10)
        );

        $user->notify(new TwoFactorOtp($otp));

        $pendingId = $pendingId ?: Str::random(40);

        Cache::put(
            'mobile_2fa_' . $pendingId,
            ['user_id' => $user->id, 'otp' => Hash::make($otp)],
            now()->addMinutes(10)
        );

        $this->logAttempt($user->id, (string) $user->email, $request->ip(), $request->userAgent(), 'success', 'otp_sent', '2fa');

        return response()->json([
            'success' => true,
            'two_factor_required' => true,
            'message' => __('auth.2fa_otp_sent'),
            'pending_id' => $pendingId,
            'sent_to' => $this->maskEmail((string) $user->email),
        ]);
    }

    protected function completeLogin(User $user, Request $request): JsonResponse
    {
        $ip = $request->ip();
        $ua = $request->userAgent();
        $deviceName = (string) ($request->input('device_name') ?: 'Mobile App');

        $this->logAttempt($user->id, (string) ($user->email ?: $user->phone), $ip, $ua, 'success');

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
            'last_user_agent' => $ua,
        ]);

        $this->logActivity($user, 'user_logged_in', $request, $deviceName);

        // Carry over anything the shopper did as a guest on this device.
        $this->mergeGuestData($request, $user);

        // Revoke old tokens for this same device name so they don't pile up.
        $user->tokens()->where('name', $deviceName)->delete();

        $token = $user->createToken($deviceName, ['mobile'])->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => __('auth.login_success'),
            'token' => $token,
            'user' => $this->userPayload($user),
        ]);
    }

    /**
     * Guest → account continuity: whatever was added to the cart / wishlist on this
     * device before signing in is merged into the freshly authenticated account
     * (quantities are summed, capped at 99) and the guest caches are dropped.
     */
    protected function mergeGuestData(Request $request, User $user): void
    {
        $guestId = (string) $request->input('guest_id', $request->header('X-Guest-Id', ''));
        $wishlistGuestId = (string) $request->input('wishlist_guest_id', $request->header('X-Wishlist-Guest-Id', $guestId));

        if ($guestId === '' && $wishlistGuestId === '') {
            return;
        }

        try {
            $guestCart = Cache::get('guest_cart_' . $guestId, []) ?? [];
            if (!empty($guestCart)) {
                $cart = [];
                foreach (CartItem::where('user_id', $user->id)->get(['item_no', 'uom', 'barcode', 'qty']) as $row) {
                    $cart[$row->item_no . '|' . $row->uom . '|' . $row->barcode] = (int) $row->qty;
                }
                foreach ($guestCart as $key => $qty) {
                    $key = (string) $key;
                    $cart[$key] = min(99, (int) ($cart[$key] ?? 0) + max(1, (int) $qty));
                }

                CartItem::where('user_id', $user->id)->delete();
                foreach ($cart as $key => $qty) {
                    [$itemNo, $uom, $barcode] = array_pad(explode('|', $key, 3), 3, '');
                    CartItem::create([
                        'user_id' => $user->id,
                        'item_no' => $itemNo,
                        'uom' => $uom,
                        'barcode' => $barcode,
                        'qty' => (int) $qty,
                    ]);
                }
            }
            Cache::forget('guest_cart_' . $guestId);

            $guestWishlist = $wishlistGuestId !== '' ? (Cache::get('guest_wishlist_' . $wishlistGuestId, []) ?? []) : [];
            foreach (array_keys($guestWishlist) as $key) {
                [$itemNo, $uom, $barcode] = array_pad(explode('|', (string) $key, 3), 3, '');
                Wishlist::firstOrCreate(
                    ['user_id' => $user->id, 'item_no' => $itemNo, 'uom' => $uom, 'barcode' => $barcode],
                    []
                );
            }
            if ($wishlistGuestId !== '') {
                Cache::forget('guest_wishlist_' . $wishlistGuestId);
            }
        } catch (\Throwable $e) {
            // Never block a sign-in because of a merge problem.
        }
    }

    protected function userPayload(?User $user): array
    {
        if (!$user) {
            return [];
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar' => $user->avatar,
            'type' => $user->type,
            'two_factor_enabled' => (bool) $user->two_factor_enabled,
            'phone_verified' => !is_null($user->phone_verified_at),
            'email_verified' => !is_null($user->email_verified_at),
            'gender' => $user->profile?->gender,
            'age' => $user->profile?->date_of_birth?->age,
        ];
    }

    protected function logAttempt(?int $userId, ?string $credential, ?string $ip, ?string $ua, string $status, ?string $reason = null, string $type = 'login'): void
    {
        try {
            LoginAttempt::create([
                'company_id' => 1,
                'user_id' => $userId,
                'email' => $credential,
                'ip_address' => $ip,
                'user_agent' => $ua,
                'attempt_type' => $type,
                'status' => $status,
                'failure_reason' => $reason,
            ]);
        } catch (\Throwable $e) {
            // never block login on analytics
        }
    }

    protected function guardBruteForce(?string $ip, ?string $ua): void
    {
        try {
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
        } catch (\Throwable $e) {
            // ignore
        }
    }

    protected function logActivity(User $user, string $action, Request $request, ?string $deviceName = null): void
    {
        try {
            ActivityLog::create([
                'user_id' => $user->id,
                'log_type' => 'info',
                'action' => $action,
                'description' => $deviceName
                    ? "{$user->name} {$action} from {$deviceName}"
                    : "{$user->name} {$action}",
                'module' => 'auth',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /**
     * Send a password-reset link to the given email.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        // Always return success to avoid user enumeration.
        if (!$user || $user->status !== 'active') {
            return response()->json([
                'success' => true,
                'message' => __('auth.forgot_sent_msg'),
            ]);
        }

        \Illuminate\Support\Facades\Password::sendResetLink(['email' => $validated['email']]);

        return response()->json([
            'success' => true,
            'message' => __('auth.forgot_sent_msg'),
        ]);
    }

    protected function normalizePhone(string $input): ?string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $input);
        if (strlen($cleaned) < 9) return null;
        if (strlen($cleaned) > 15) return null;
        if (str_starts_with($cleaned, '966')) $cleaned = substr($cleaned, 3);
        $cleaned = ltrim($cleaned, '0');

        return '+966' . $cleaned;
    }

    protected function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);
        $name = $parts[0];
        $visible = $name === '' ? '' : $name[0];
        $masked = $name === '' ? '' : $visible . str_repeat('*', max(strlen($name) - 1, 0));

        return $masked . '@' . ($parts[1] ?? '');
    }
}

