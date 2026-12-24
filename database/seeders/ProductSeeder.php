<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * 28 sản phẩm lấy từ CSDL SQL Server cũ (data/products.json). Đã sửa khi chuyển:
     * bỏ link ảnh chết, thêm biến thể cho hai thắt lưng, tên màu sang tiếng Việt.
     */
    public function run(): void
    {
        $brand = Brand::create(['name' => 'TORANO']);
        $categories = Category::pluck('id', 'slug');
        $products = json_decode(file_get_contents(__DIR__.'/data/products.json'), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($products, $brand, $categories) {
            foreach ($products as $i => $data) {
                $product = new Product([
                    ...collect($data)->except(['category', 'images', 'variants'])->all(),
                    'category_id' => $categories[$data['category']],
                    'brand_id' => $brand->id,
                    'slug' => Str::slug($data['name']),
                ]);
                // Giãn ngày tạo để sắp xếp "Mới nhất" có ý nghĩa.
                $product->created_at = now()->subDays(count($products) - $i);
                $product->save();

                $product->images()->createMany(
                    collect($data['images'])->map(fn ($url, $order) => ['url' => $url, 'sort_order' => $order])
                );
                $product->variants()->createMany($data['variants']);
            }
        });
    }
}
