<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Management\ManagementUser;
use App\Support\StaffRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ManagementUserController extends Controller
{
    protected const PER_PAGE = 25;

    protected const USER_TYPES = ['management'];

    public function index(Request $request)
    {
        $tab = $this->resolveType($request->input('tab', 'management'));
        $search = trim((string) $request->input('search'));

        $query = $this->modelFor($tab)::query();

        if ($search) {
            $fields = ['name', 'username', 'email', 'phone'];
            $query->where(function ($q) use ($search, $fields) {
                foreach ($fields as $field) {
                    $q->orWhere($field, 'like', "%{$search}%");
                }
            });
        }

        $users = $query->orderBy('name')->paginate(self::PER_PAGE, ['*'], 'page');

        return view('management.users.index', [
            'tab' => $tab,
            'users' => $users,
            'search' => $search,
            'managementCount' => ManagementUser::count(),
            'currentUserId' => Auth::guard('management')->id(),
            'activeAdminCount' => $this->activeAdministrators(),
        ]);
    }

    public function create(Request $request)
    {
        $type = $this->resolveType($request->input('type', 'management'));

        return view('management.users.create', compact('type'));
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $this->resolveType($request->input('type', 'management'));
        $data = $this->validatedUserData($request, $type, true);
        $data['is_active'] = true;

        $user = $this->modelFor($type)::create($data);

        $this->record('user_created', ucfirst($type) . ' user "' . $user->name . '" created.', [
            'type' => $type,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()->route('management.users', ['tab' => $type])
            ->with('success', ucfirst($type) . ' user "' . $user->name . '" created.');
    }

    public function edit(Request $request, string $type, int $id)
    {
        $type = $this->resolveType($type);
        $user = $this->modelFor($type)::findOrFail($id);

        return view('management.users.edit', compact('type', 'user'));
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $type = $this->resolveType($type);
        $user = $this->modelFor($type)::findOrFail($id);
        $data = $this->validatedUserData($request, $type, false, $user);

        if ($type === 'management'
            && $user->is_active
            && $user->isAdministrator()
            && $data['role'] !== ManagementUser::ROLE_ADMINISTRATOR
            && $this->activeAdministrators() <= 1
        ) {
            return redirect()->back()->withInput()
                ->withErrors(['role' => 'You cannot demote the last active administrator.']);
        }

        $changed = [];
        foreach ($data as $field => $value) {
            if ((string) $user->{$field} !== (string) $value) {
                $changed[$field] = ['old' => $user->{$field}, 'new' => $value];
            }
        }

        $user->update($data);

        if ($changed) {
            $this->record('user_updated', ucfirst($type) . ' user "' . $user->name . '" updated.', [
                'type' => $type,
                'changed' => $changed,
            ]);
        }

        return redirect()->route('management.users', ['tab' => $type])
            ->with('success', 'User "' . $user->name . '" updated.');
    }

    public function showResetPassword(Request $request, string $type, int $id)
    {
        $type = $this->resolveType($type);
        $user = $this->modelFor($type)::findOrFail($id);

        return view('management.users.password', compact('type', 'user'));
    }

    public function resetPassword(Request $request, string $type, int $id): RedirectResponse
    {
        $type = $this->resolveType($type);
        $user = $this->modelFor($type)::findOrFail($id);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update(['password' => $validated['password']]);

        $actor = Auth::guard('management')->user();
        $this->record('password_reset', 'Password reset for ' . ucfirst($type) . ' user "' . $user->name . '".', [
            'type' => $type,
            'reset_by' => $actor?->username,
        ]);
        $this->recordSecurity('password_reset', 'Password for ' . ucfirst($type) . ' user "' . $user->name . '" was reset by "' . ($actor?->username ?? 'unknown') . '".', 'high', $user->id, [
            'type' => $type,
            'reset_by' => $actor?->username,
        ]);

        return redirect()->route('management.users', ['tab' => $type])
            ->with('success', 'Password reset for "' . $user->name . '".');
    }

    public function toggleActive(Request $request, string $type, int $id): RedirectResponse
    {
        $type = $this->resolveType($type);
        $user = $this->modelFor($type)::findOrFail($id);

        $error = $this->activationGuard($type, $user);
        if ($error) {
            return redirect()->back()->with('error', $error);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        $this->record('account_' . $status, ucfirst($type) . ' user "' . $user->name . '" ' . $status . '.', [
            'type' => $type,
            'email' => $user->email,
        ]);
        $this->recordSecurity('account_' . $status, ucfirst($type) . ' user "' . $user->name . '" was ' . $status . ' by "' . (Auth::guard('management')->user()?->username ?? 'unknown') . '".', $status === 'deactivated' ? 'medium' : 'low', $user->id, [
            'type' => $type,
            'email' => $user->email,
        ]);

        return redirect()->back()->with('success', 'User "' . $user->name . '" ' . $status . '.');
    }

    public function destroy(Request $request, string $type, int $id): RedirectResponse
    {
        $type = $this->resolveType($type);
        $user = $this->modelFor($type)::findOrFail($id);

        if ($type === 'management' && $user->id === Auth::guard('management')->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        if ($type === 'management' && $user->isAdministrator() && $this->activeAdministrators() <= 1) {
            return redirect()->back()->with('error', 'You cannot delete the last administrator account.');
        }

        $name = $user->name;
        $user->delete();

        $this->record('user_deleted', 'Deleted ' . ucfirst($type) . ' user "' . $name . '".', [
            'type' => $type,
        ]);

        return redirect()->route('management.users', ['tab' => $type])
            ->with('success', 'User "' . $name . '" deleted.');
    }

    protected function validatedUserData(Request $request, string $type, bool $withPassword = false, $ignore = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'max:255',
                Rule::unique('management_users', 'username')->ignore($ignore?->id),
            ],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('management_users', 'email')->ignore($ignore?->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(ManagementUser::ROLES)],
        ];
        if ($withPassword) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $request->validate($rules);
    }

    protected function activationGuard(string $type, $user): ?string
    {
        if ($type === 'management' && $user->id === Auth::guard('management')->id()) {
            return 'You cannot deactivate your own account.';
        }

        if ($type === 'management' && $user->is_active && $user->isAdministrator() && $this->activeAdministrators() <= 1) {
            return 'You cannot deactivate the last active administrator account.';
        }

        return null;
    }

    protected function activeAdministrators(): int
    {
        return ManagementUser::query()
            ->where('role', ManagementUser::ROLE_ADMINISTRATOR)
            ->where('is_active', true)
            ->count();
    }

    protected function resolveType(string $type): string
    {
        return in_array($type, self::USER_TYPES, true) ? $type : 'management';
    }

    protected function modelFor(string $type): string
    {
        return ManagementUser::class;
    }

    protected function record(string $action, string $description, array $metadata = []): void
    {
        app(StaffRecorder::class)->activity(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            $action,
            $description,
            'users',
            'info',
            $metadata,
        );
    }

    protected function recordSecurity(string $eventType, string $description, string $severity, int $targetUserId, array $metadata = []): void
    {
        app(StaffRecorder::class)->security(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            $eventType,
            $description,
            $severity,
            $metadata + ['target_user_id' => $targetUserId],
        );
    }
}
