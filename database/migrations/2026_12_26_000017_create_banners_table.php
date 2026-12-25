<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Đưa sẵn 4 ảnh đang dùng vào bảng, để trang đang chạy thật không bị mất banner sau khi cập nhật.
        DB::table('banners')->insert(array_map(fn (int $i) => [
            'image' => "assets/img/slide_{$i}_img.jpg", 'sort_order' => $i, 'created_at' => now(), 'updated_at' => now(),
        ], [1, 2, 3, 4]));
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
