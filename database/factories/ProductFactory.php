<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Áo mẫu '.fake()->unique()->numberBetween(1, 99999);

        return [
            'category_id' => fn () => Category::firstOrCreate(['slug' => 'ao-khoac'], ['name' => 'Áo Khoác'])->id,
            'code' => 'SP'.fake()->unique()->numberBetween(1, 99999),
            'name' => $name,
            'slug' => Str::slug($name),
            'original_price' => 300_000,
            'sale_price' => 200_000,
        ];
    }
}
