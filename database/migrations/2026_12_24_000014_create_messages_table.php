<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            // Cuộc trò chuyện là của khách nào. Đồ án cũ viết cứng id admin = 2
            // nên chỉ một quản trị viên trả lời được.
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            // sender_id = customer_id: khách gửi. Khác: quản trị viên trả lời.
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('body', 1000);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
