<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bộ sưu tập ở trang chủ (Đồ Thu Đông, Đồ Công Sở, Đồ Thể Thao).
        // Đồ án cũ viết cứng thành "danh mục ảo" 19, 20, 21 trong code.
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
