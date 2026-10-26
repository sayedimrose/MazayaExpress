<?php

namespace App\Http\Controllers;

use App\Models\Management\ManagementUser;
use App\Support\StaffRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagementAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('management')->check()) {
            return redirect()->route('management.dashboard');
        }

        return view('management.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $recorder = app(StaffRecorder::class);
        $user = ManagementUser::where('username', $credentials['username'])->first();

        if ($user && $user->is_active === false) {
            $recorder->loginAttempt(StaffRecorder::TYPE_MANAGEMENT, $user->id, $credentials['username'], 'failure', 'account_deactivated');
            $recorder->security(StaffRecorder::TYPE_MANAGEMENT, $user->id, 'account_login_blocked', 'Login attempt blocked for deactivated account "' . $user->username . '".', 'high', ['username' => $credentials['username']]);

            return back()
                ->withErrors(['username' => 'This account has been deactivated.'])
                ->onlyInput('username');
        }

        if (Auth::guard('management')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            Auth::guard('management')->user()->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ])->save();

            $recorder->loginAttempt(StaffRecorder::TYPE_MANAGEMENT, Auth::guard('management')->id(), $credentials['username'], 'success');
            $recorder->activity(StaffRecorder::TYPE_MANAGEMENT, Auth::guard('management')->id(), 'logged_in', 'Management user logged in.', 'auth', 'info', ['username' => $credentials['username']]);

            return redirect()->intended(route('management.dashboard'));
        }

        $recorder->loginAttempt(StaffRecorder::TYPE_MANAGEMENT, $user?->id, $credentials['username'], 'failure', 'invalid_credentials');

        return back()
            ->withErrors(['username' => 'These credentials do not match our records.'])
            ->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        $recorder = app(StaffRecorder::class);
        $userId = Auth::guard('management')->id();
        $username = Auth::guard('management')->user()?->username;

        Auth::guard('management')->logout();
        $request->session()->regenerateToken();

        if ($userId) {
            $recorder->activity(StaffRecorder::TYPE_MANAGEMENT, $userId, 'logged_out', 'Management user logged out.', 'auth', 'info', ['username' => $username]);
        }

        return redirect()->route('management.login');
    }
}
