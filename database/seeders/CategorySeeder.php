<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /** 16 danh mục của đồ án cũ, thêm slug và ảnh để không phải viết cứng id trong giao diện. */
    public function run(): void
    {
        $tree = [
            'Áo nam' => [
                'Áo Khoác' => 'home_category_1_img.jpg',
                'Áo - Quần Nỉ' => 'home_category_2_img.jpg',
                'Áo Polo' => 'home_category_5_img.jpg',
                'Áo Sơ Mi' => 'home_category_7_img.jpg',
                'Áo Thun' => 'home_category_8_img.jpg',
                'Áo Blazer' => null,
                'Áo Len' => null,
            ],
            'Quần nam' => [
                'Quần Dài Kaki' => 'home_category_3_img.jpg',
                'Quần Âu' => 'home_category_6_img.jpg',
                'Quần Gió' => null,
                'Quần Jeans' => 'home_category_4_img.jpg',
                'Quần Short' => null,
            ],
            'Phụ kiện' => [
                'Thắt Lưng' => null,
            ],
        ];

        $order = 0;
        foreach ($tree as $parentName => $children) {
            $parent = Category::create([
                'name' => $parentName,
                'slug' => Str::slug($parentName),
                'sort_order' => ++$order,
            ]);

            foreach ($children as $name => $image) {
                Category::create([
                    'parent_id' => $parent->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'image' => $image ? 'assets/img/'.$image : null,
                    'sort_order' => ++$order,
                ]);
            }
        }
    }
}
