<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
            $table->string('customer_phone', 20);
            $table->string('customer_whatsapp_id')->nullable();
            $table->enum('stage', [
                'init', 'faq', 'collect_name', 'collect_phone',
                'collect_address', 'collect_pincode', 'collect_quantity',
                'collect_payment', 'confirm', 'completed', 'abandoned'
            ])->default('init');
            $table->json('collected_data')->nullable();
            $table->json('conversation_history')->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamps();

            $table->index(['customer_phone', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_conversations');
    }
};
