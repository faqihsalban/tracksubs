<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'vendor_id' => Vendor::factory(),
            'name' => fake()->word().' Plan',
            'description' => fake()->sentence(),
            'amount' => fake()->randomFloat(2, 1, 100),
            'currency' => 'USD',
            'billing_period' => 'monthly',
            'start_date' => now()->subMonth(),
            'next_billing_date' => now()->addMonth(),
            'is_active' => true,
        ];
    }
}
