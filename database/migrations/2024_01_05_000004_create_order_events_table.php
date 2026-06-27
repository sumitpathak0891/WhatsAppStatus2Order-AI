<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 60);
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->enum('status', ['success','pending','failed'])->default('success');
            $table->timestamps();
            $table->index(['order_id','created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('order_events'); }
};
