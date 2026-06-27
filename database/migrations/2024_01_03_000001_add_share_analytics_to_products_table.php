<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('share_count')->default(0)->after('views');
            $table->unsignedBigInteger('whatsapp_click_count')->default(0)->after('share_count');
            $table->decimal('compare_price', 10, 2)->nullable()->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['share_count', 'whatsapp_click_count', 'compare_price']);
        });
    }
};
