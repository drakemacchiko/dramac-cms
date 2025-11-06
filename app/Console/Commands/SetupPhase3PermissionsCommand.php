<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class SetupPhase3PermissionsCommand extends Command
{
    protected $signature = 'dramac:setup-phase3-permissions';
    protected $description = 'Setup permissions for Phase 3 features';

    public function handle()
    {
        $this->info('🚀 Setting up Phase 3 permissions...');
        $this->newLine();

        // Create Phase 3 permissions
        $permissions = [
            'manage_appearance' => 'Manage theme settings and appearance',
            'manage_themes' => 'Manage themes and customization',
            'manage_navigation' => 'Manage navigation menus',
            'manage_widgets' => 'Manage widgets and sidebars',
            'manage_forms' => 'Manage contact forms',
            'view_form_submissions' => 'View form submissions',
            'delete_form_submissions' => 'Delete form submissions',
            'view_performance_metrics' => 'View performance dashboard',
            'manage_cache' => 'Manage cache and performance',
            'access_api' => 'Access API endpoints',
            'manage_api_tokens' => 'Manage API authentication tokens',
        ];

        $this->info('📝 Creating permissions...');
        foreach ($permissions as $permission => $description) {
            Permission::firstOrCreate(['name' => $permission]);
            $this->line("  ✓ {$permission}");
        }
        $this->newLine();

        // Setup roles
        $this->info('👥 Configuring roles...');
        
        // Super Admin gets all permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdminRole->syncPermissions(Permission::all());
        $this->line("  ✓ Super Admin - All permissions granted");

        // Admin gets most permissions except sensitive ones
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminPermissions = [
            'manage_appearance',
            'manage_themes',
            'manage_navigation', 
            'manage_widgets',
            'manage_forms',
            'view_form_submissions',
            'view_performance_metrics',
            'access_api',
        ];
        $adminRole->syncPermissions($adminPermissions);
        $this->line("  ✓ Admin - Core permissions granted");

        // Editor gets content-related permissions
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $editorPermissions = [
            'manage_navigation',
            'manage_widgets', 
            'view_form_submissions',
        ];
        $editorRole->syncPermissions($editorPermissions);
        $this->line("  ✓ Editor - Content permissions granted");
        $this->newLine();

        // Assign roles to existing users
        $this->info('🔐 Assigning roles to existing users...');
        
        // Get users and assign appropriate roles
        $users = User::all();
        foreach ($users as $user) {
            if ($user->role === 'Super Admin' || $user->email === 'admin@example.com') {
                if (!$user->hasRole('Super Admin')) {
                    $user->assignRole('Super Admin');
                    $this->line("  ✓ {$user->email} → Super Admin");
                }
            } elseif ($user->role === 'Admin') {
                if (!$user->hasRole('Admin')) {
                    $user->assignRole('Admin');
                    $this->line("  ✓ {$user->email} → Admin");
                }
            } else {
                if (!$user->hasRole('Editor')) {
                    $user->assignRole('Editor');
                    $this->line("  ✓ {$user->email} → Editor");
                }
            }
        }

        $this->newLine();
        $this->info('✅ Phase 3 permissions setup completed successfully!');
        $this->newLine();
        
        $this->comment('You can now access the following new admin sections:');
        $this->line('  • Theme Settings (Appearance)');
        $this->line('  • Navigation Menus (Appearance)'); 
        $this->line('  • Widgets (Appearance)');
        $this->line('  • Contact Forms (Forms & Submissions)');
        $this->newLine();
        
        $this->comment('Restart your browser and clear cache to see all changes.');
    }
}