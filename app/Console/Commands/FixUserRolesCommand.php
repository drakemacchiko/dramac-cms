<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class FixUserRolesCommand extends Command
{
    protected $signature = 'dramac:fix-user-roles';
    protected $description = 'Fix user roles to match Phase 3 permissions';

    public function handle()
    {
        $this->info('🔧 Fixing user roles for Phase 3...');
        $this->newLine();

        // Fix users with super_admin role field
        $superAdmins = User::where('role', 'super_admin')->get();
        foreach ($superAdmins as $user) {
            // Remove old roles and assign Super Admin
            $user->syncRoles(['Super Admin']);
            $this->line("✓ {$user->email} → Super Admin");
        }

        // Fix users with tenant_admin role field  
        $tenantAdmins = User::where('role', 'tenant_admin')->get();
        foreach ($tenantAdmins as $user) {
            // Remove old roles and assign Admin
            $user->syncRoles(['Admin']);
            $this->line("✓ {$user->email} → Admin");
        }

        // Fix users with editor role field
        $editors = User::where('role', 'editor')->get();
        foreach ($editors as $user) {
            // Make sure they have Editor role
            $user->syncRoles(['Editor']);
            $this->line("✓ {$user->email} → Editor");
        }

        // Special case: admin@dramac.local should be Super Admin
        $specialAdmin = User::where('email', 'admin@dramac.local')->first();
        if ($specialAdmin) {
            $specialAdmin->syncRoles(['Super Admin']);
            $this->line("✓ {$specialAdmin->email} → Super Admin (special case)");
        }

        $this->newLine();
        $this->info('✅ User roles have been fixed!');
        $this->newLine();
        
        $this->comment('Current role assignments:');
        $users = User::all();
        foreach ($users as $user) {
            $roles = $user->roles->pluck('name')->join(', ') ?: 'None';
            $this->line("  {$user->email} → {$roles}");
        }
    }
}