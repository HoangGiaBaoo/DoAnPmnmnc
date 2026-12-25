<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Đánh giá hiện ngay sau khi gửi, không còn bước duyệt. Các đánh giá đang chờ duyệt cũng hiện luôn. */
    public function up(): void
    {
        Schema::table('reviews', fn (Blueprint $table) => $table->dropColumn('is_approved'));
    }

    public function down(): void
    {
        Schema::table('reviews', fn (Blueprint $table) => $table->boolean('is_approved')->default(true));
    }
};
