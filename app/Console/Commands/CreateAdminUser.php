<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--email=admin@dramac.local} {--password=password} {--name=Admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user with super_admin role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email');
        $password = $this->option('password');
        $name = $this->option('name');

        // Check if user already exists
        $existingUser = User::where('email', $email)->first();
        if ($existingUser) {
            $this->info("User with email {$email} already exists. Updating password...");
            $existingUser->update([
                'password' => Hash::make($password)
            ]);
            $user = $existingUser;
        } else {
            // Get the first tenant or create one
            $tenant = Tenant::first();
            if (!$tenant) {
                $tenant = Tenant::create([
                    'name' => 'Default Tenant',
                    'slug' => 'default',
                    'domain' => 'localhost',
                    'is_active' => true,
                ]);
            }

            // Create new user
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'tenant_id' => $tenant->id,
            ]);
            
            $this->info("Created new user: {$email}");
        }

        // Ensure super_admin role exists
        $role = Role::firstOrCreate(['name' => 'super_admin']);
        
        // Assign role to user
        if (!$user->hasRole('super_admin')) {
            $user->assignRole('super_admin');
            $this->info("Assigned super_admin role to user.");
        }

        $this->info("Admin user ready!");
        $this->info("Email: {$email}");
        $this->info("Password: {$password}");
        
        return 0;
    }
}
