<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('awb_code')->nullable();
            $table->string('courier_name')->nullable();
            $table->string('courier_company_id')->nullable();
            $table->enum('status', [
                'pending', 'picked_up', 'in_transit',
                'out_for_delivery', 'delivered', 'undelivered', 'cancelled'
            ])->default('pending');
            $table->text('status_description')->nullable();
            $table->string('current_location')->nullable();
            $table->timestamp('estimated_delivery')->nullable();
            $table->json('tracking_history')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking');
    }
};
