<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create super admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'super@dramac.local',
            'password' => Hash::make('password'),
            'tenant_id' => null,
            'role' => 'super_admin',
        ]);

        // Get tenants and create users for each
        $tenants = Tenant::where('active', true)->get();

        foreach ($tenants as $tenant) {
            // Create tenant admin
            User::create([
                'name' => 'Admin - ' . $tenant->name,
                'email' => 'admin@' . $tenant->subdomain . '.dramac.local',
                'password' => Hash::make('password'),
                'tenant_id' => $tenant->id,
                'role' => 'tenant_admin',
            ]);

            // Create editors for tenant
            User::factory()->editor()->count(2)->create([
                'tenant_id' => $tenant->id,
            ]);
        }
    }
}
