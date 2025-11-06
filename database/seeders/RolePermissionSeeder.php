<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Page permissions
            'view pages',
            'create pages', 
            'edit pages',
            'delete pages',
            'publish pages',
            
            // Post permissions
            'view posts',
            'create posts',
            'edit posts', 
            'delete posts',
            'publish posts',
            'edit own posts',
            
            // Media permissions
            'view media',
            'upload media',
            'edit media',
            'delete media',
            
            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            
            // Settings permissions
            'view settings',
            'edit settings',
            
            // Tenant permissions
            'view tenants',
            'create tenants',
            'edit tenants',
            'delete tenants',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::create(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $tenantAdmin = Role::create(['name' => 'tenant_admin']);
        $tenantAdmin->givePermissionTo([
            'view pages', 'create pages', 'edit pages', 'delete pages', 'publish pages',
            'view posts', 'create posts', 'edit posts', 'delete posts', 'publish posts',
            'view media', 'upload media', 'edit media', 'delete media',
            'view users', 'create users', 'edit users', 'delete users',
            'view settings', 'edit settings',
        ]);

        $editor = Role::create(['name' => 'editor']);
        $editor->givePermissionTo([
            'view pages', 'create pages', 'edit pages',
            'view posts', 'create posts', 'edit posts', 'edit own posts',
            'view media', 'upload media', 'edit media',
        ]);

        // Assign roles to existing users
        $users = User::all();
        foreach ($users as $user) {
            if ($user->role === 'super_admin') {
                $user->assignRole('super_admin');
            } elseif ($user->role === 'tenant_admin') {
                $user->assignRole('tenant_admin');
            } elseif ($user->role === 'editor') {
                $user->assignRole('editor');
            }
        }
    }
}