<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckUserRolesCommand extends Command
{
    protected $signature = 'dramac:check-user-roles';
    protected $description = 'Check and fix user roles';

    public function handle()
    {
        $this->info('👥 Current Users and Roles:');
        $this->newLine();

        $users = User::all();
        foreach ($users as $user) {
            $spatiePoles = $user->roles->pluck('name')->join(', ') ?: 'None';
            $this->line("📧 {$user->email}");
            $this->line("   Role Field: {$user->role}");
            $this->line("   Spatie Roles: {$spatiePoles}");
            $this->newLine();
        }

        // Fix Super Admin users
        $this->info('🔧 Fixing Super Admin users...');
        $superAdmins = User::where('role', 'Super Admin')->get();
        foreach ($superAdmins as $user) {
            if (!$user->hasRole('Super Admin')) {
                $user->assignRole('Super Admin');
                $this->line("✓ Assigned Super Admin role to {$user->email}");
            }
        }

        // Fix Admin users  
        $this->info('🔧 Fixing Admin users...');
        $admins = User::where('role', 'Admin')->get();
        foreach ($admins as $user) {
            if (!$user->hasRole('Admin')) {
                $user->assignRole('Admin');
                $this->line("✓ Assigned Admin role to {$user->email}");
            }
        }

        $this->newLine();
        $this->info('✅ User roles check completed!');
    }
}