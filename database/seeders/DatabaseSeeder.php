<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;
use App\Models\Product;
use App\Models\Review;
use App\Models\Coupon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Category::factory(10)->create();

        User::factory(20)->create();

        Product::factory(50)->create();

        Review::factory(300)->create();

        Coupon::factory(20)->create();
    }
}




