<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            // Tài khoản đã có đơn thì chỉ khóa, không xóa.
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('receiver_name', 100);
            $table->string('receiver_phone', 15);
            $table->string('receiver_email', 100);
            $table->string('receiver_address');
            $table->string('note', 500)->nullable();
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('shipping_fee')->default(0);
            $table->unsignedInteger('total');
            $table->string('payment_method', 20)->default('cod');
            $table->enum('status', ['pending', 'shipping', 'completed', 'cancelled'])->default('pending');
            $table->string('cancel_reason', 500)->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'completed_at']);
            $table->index(['user_id', 'created_at']);
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE orders ADD CONSTRAINT chk_orders_total CHECK (total = subtotal + shipping_fee)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
