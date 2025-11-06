<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        // Create main demo tenant
        $demoTenant = Tenant::create([
            'name' => 'Demo Company',
            'domain' => null,
            'subdomain' => 'demo',
            'plan_type' => 'professional',
            'active' => true,
        ]);

        // Create additional test tenants
        Tenant::factory()->create([
            'name' => 'Acme Corporation',
            'subdomain' => 'acme',
            'plan_type' => 'enterprise',
        ]);

        Tenant::factory()->create([
            'name' => 'Startup Inc',
            'subdomain' => 'startup',
            'plan_type' => 'basic',
        ]);

        // Create some inactive tenants
        Tenant::factory()->inactive()->count(2)->create();
    }
}
