<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('SALE###')),

            'discount_type' => fake()->randomElement([
                'percent',
                'fixed'
            ]),

            'discount_value' => fake()->numberBetween(5,50),

            'min_order' => fake()->numberBetween(50000,500000),

            'expires_at' => fake()->dateTimeBetween('-1 month', '+3 months'),

            'usage_limit' => fake()->numberBetween(10,200),

            'used_count' => fake()->numberBetween(0,50),
        ];
    }
}
