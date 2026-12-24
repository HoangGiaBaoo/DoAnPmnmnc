<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProductVariant> */
class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'color' => 'Đen',
            'size' => 'M',
            'size_order' => 2,
            'sku' => 'SKU'.fake()->unique()->numberBetween(1, 999999),
            'stock' => 10,
        ];
    }
}
