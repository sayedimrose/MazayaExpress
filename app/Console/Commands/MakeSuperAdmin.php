<?php

namespace App\Console\Commands;

use App\Models\System\ActivityLog;
use App\Models\System\Permission;
use App\Models\System\Role;
use App\Models\System\SecurityEvent;
use App\Models\System\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeSuperAdmin extends Command
{
    protected $signature = 'user:super-admin {email : User email or ID}';
    protected $description = 'Promote a user to Super Admin with all roles and permissions';

    public function handle(): int
    {
        $input = $this->argument('email');

        $user = is_numeric($input)
            ? User::find($input)
            : User::where('email', $input)->first();

        if (!$user) {
            $this->error("User not found: {$input}");
            return Command::FAILURE;
        }

        $user->update([
            'is_super_admin' => true,
            'type' => 'admin',
        ]);

        $adminRole = Role::firstOrCreate(
            ['slug' => 'super-admin', 'company_id' => 1],
            [
                'name' => 'Super Admin',
                'display_name' => 'Super Admin',
                'description' => 'Full system access across all modules',
                'is_system' => true,
                'is_active' => true,
            ]
        );

        $permissions = Permission::where('company_id', 1)->get();

        if ($permissions->isEmpty()) {
            $modules = ['auth', 'ecommerce', 'admin', 'system', 'warehouse', 'reports'];
            $actions = ['view', 'create', 'edit', 'delete', 'export', 'import', 'manage'];

            foreach ($modules as $module) {
                foreach ($actions as $action) {
                    Permission::create([
                        'company_id' => 1,
                        'name' => "{$module}.{$action}",
                        'slug' => "{$module}.{$action}",
                        'display_name' => ucfirst($action) . ' ' . ucfirst($module),
                        'module' => $module,
                        'guard_name' => 'web',
                        'is_system' => true,
                        'is_active' => true,
                    ]);
                }
            }

            $permissions = Permission::where('company_id', 1)->get();
        }

        $adminRole->permissions()->syncWithoutDetaching($permissions->pluck('id'));

        $user->roles()->syncWithoutDetaching([$adminRole->id]);

        ActivityLog::create([
            'user_id' => $user->id,
            'log_type' => 'info',
            'action' => 'user_promoted_super_admin',
            'description' => "User {$user->email} promoted to Super Admin",
            'module' => 'admin',
        ]);

        SecurityEvent::create([
            'company_id' => 1,
            'user_id' => $user->id,
            'event_type' => 'permission_escalation',
            'severity' => 'medium',
            'description' => "User {$user->email} granted Super Admin privileges",
        ]);

        $this->info("User {$user->email} promoted to Super Admin with all permissions.");
        return Command::SUCCESS;
    }
}
