<?php
namespace Database\Factories;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        $random = mt_rand(1,100);

        if ($random <= 40) {
            $rating = 5;
        } elseif ($random <= 70) {
            $rating = 4;
        } elseif ($random <= 90) {
            $rating = 3;
        } else {
            $rating = fake()->numberBetween(1,2);
        }

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'product_id' => Product::inRandomOrder()->first()->id,
            'rating' => $rating,
            'comment' => fake()->sentence(12),
        ];
    }
}
