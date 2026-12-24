<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('color', 50);
            $table->string('size', 20);
            $table->unsignedTinyInteger('size_order')->default(0);
            $table->string('sku', 50)->unique();
            // unsigned: CSDL tự chặn tồn kho âm khi hai người mua cùng lúc.
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('extra_price')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['product_id', 'color', 'size']);
            $table->index(['color', 'size']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
