<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class Phase3PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Create Phase 3 permissions
        $permissions = [
            // Appearance permissions
            'manage_appearance',
            'manage_themes',
            'manage_navigation',
            'manage_widgets',
            
            // Form permissions
            'manage_forms',
            'view_form_submissions',
            'delete_form_submissions',
            
            // Performance permissions
            'view_performance_metrics',
            'manage_cache',
            
            // API permissions
            'access_api',
            'manage_api_tokens',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Update Super Admin role to have all permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdminRole->syncPermissions(Permission::all());

        // Update Admin role with appropriate permissions
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminPermissions = [
            'manage_appearance',
            'manage_themes', 
            'manage_navigation',
            'manage_widgets',
            'manage_forms',
            'view_form_submissions',
            'view_performance_metrics',
        ];
        $adminRole->syncPermissions($adminPermissions);

        // Create Editor role with limited permissions
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $editorPermissions = [
            'manage_navigation',
            'manage_widgets',
            'view_form_submissions',
        ];
        $editorRole->syncPermissions($editorPermissions);

        // Assign Super Admin role to existing users who are Super Admins
        $superAdmins = User::where('role', 'Super Admin')->get();
        foreach ($superAdmins as $user) {
            $user->assignRole('Super Admin');
        }

        // Assign Admin role to existing users who are Admins
        $admins = User::where('role', 'Admin')->get();
        foreach ($admins as $user) {
            $user->assignRole('Admin');
        }

        $this->command->info('Phase 3 permissions have been created and assigned successfully!');
    }
}