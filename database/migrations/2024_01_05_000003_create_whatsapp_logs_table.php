<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient_phone', 20);
            $table->string('recipient_name', 120)->nullable();
            $table->string('recipient_type', 30)->default('customer'); // customer|broker|vendor
            $table->longText('message_body');
            $table->enum('status', ['sent','delivered','failed','simulated'])->default('simulated');
            $table->string('provider', 20)->default('simulation');
            $table->json('response')->nullable();
            $table->timestamps();
            $table->index(['user_id','order_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('whatsapp_logs'); }
};
