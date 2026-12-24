<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CollectionSeeder::class,
            // Đơn hàng, đánh giá mẫu để trang quản trị có số liệu khi demo.
            OrderSeeder::class,
        ]);
    }
}
