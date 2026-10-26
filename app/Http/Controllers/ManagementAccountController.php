<?php

namespace App\Http\Controllers;

use App\Support\StaffRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ManagementAccountController extends Controller
{
    public function showProfile()
    {
        return view('management.profile', [
            'user' => Auth::guard('management')->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::guard('management')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('management_users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $recorder = app(StaffRecorder::class);
        $changed = [];

        foreach ($data as $field => $value) {
            if ((string) $user->{$field} !== (string) $value) {
                $changed[$field] = ['old' => $user->{$field}, 'new' => $value];
            }
        }

        $user->update($data);

        if ($changed) {
            $recorder->activity(StaffRecorder::TYPE_MANAGEMENT, $user->id, 'profile_updated', 'Management user updated their profile.', 'profile', 'info', ['changed' => $changed]);
        }

        if (isset($changed['email'])) {
            $recorder->security(StaffRecorder::TYPE_MANAGEMENT, $user->id, 'account_email_changed', 'Management user email changed from "' . $changed['email']['old'] . '" to "' . $changed['email']['new'] . '".', 'medium', ['old' => $changed['email']['old'], 'new' => $changed['email']['new']]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    public function showSettings()
    {
        return view('management.settings', [
            'user' => Auth::guard('management')->user(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = Auth::guard('management')->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Your current password is incorrect.'])
                ->withInput();
        }

        $user->update([
            'password' => $request->password,
        ]);

        $recorder = app(StaffRecorder::class);
        $recorder->activity(StaffRecorder::TYPE_MANAGEMENT, $user->id, 'password_changed', 'Management user changed their password.', 'settings', 'info');
        $recorder->security(StaffRecorder::TYPE_MANAGEMENT, $user->id, 'password_changed', 'Management user password was changed.', 'high');

        return back()->with('success', 'Password updated successfully.');
    }
}
