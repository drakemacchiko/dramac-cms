<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'domain' => null,
            'subdomain' => fake()->slug(),
            'plan_type' => fake()->randomElement(['free', 'basic', 'professional', 'enterprise']),
            'active' => true,
        ];
    }

    public function withDomain(): static
    {
        return $this->state(fn (array $attributes) => [
            'domain' => fake()->domainName(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }
}