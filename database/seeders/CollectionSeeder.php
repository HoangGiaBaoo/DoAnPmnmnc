<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        $collections = [
            'Đồ Thu Đông' => Product::where('code', 'like', 'JKT%')->orWhere('code', 'like', 'NIS%')->pluck('id'),
            'Đồ Công Sở' => Product::where('code', 'like', 'PAN%')->orWhere('code', 'like', 'BLT%')->pluck('id'),
            // Đồ án cũ lấy theo danh mục Polo/Thun/Short đang trống nên tab này không có gì.
            'Đồ Thể Thao' => Product::whereIn('code', ['JKT002', 'JKT005', 'JKT008', 'JKT010', 'NIS001', 'NIS002', 'NIS003', 'NIS004'])->pluck('id'),
        ];

        $order = 0;
        foreach ($collections as $name => $productIds) {
            Collection::create(['name' => $name, 'slug' => Str::slug($name), 'sort_order' => ++$order])
                ->products()->attach($productIds);
        }
    }
}
