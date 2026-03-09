<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseDemoSeeder extends Seeder
{
    public function run(): void
    {
        Category::factory(5)->create()->each(function ($cat) {
            Product::factory(10)->create(['category_id' => $cat->id]);
        });
    }
}