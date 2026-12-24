<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            // Tiền Việt không có phần lẻ nên lưu số nguyên, tránh sai số.
            $table->unsignedInteger('original_price');
            $table->unsignedInteger('sale_price');
            $table->string('material', 100)->nullable();
            $table->string('fit_type', 50)->nullable();
            $table->string('origin', 100)->nullable();
            $table->string('short_description', 500)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            // Xóa mềm: đơn hàng cũ vẫn tra được sản phẩm.
            $table->softDeletes();

            // Không có cột tồn kho ở đây: tồn kho = tổng tồn của các biến thể.
            $table->index(['is_active', 'sale_price']);
            $table->index('created_at');
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE products ADD CONSTRAINT chk_products_price CHECK (sale_price > 0 AND sale_price <= original_price)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
