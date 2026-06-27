<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Add collection_id and tracking_number to orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('collection_id')->nullable()->after('dealer_id')
                  ->constrained('product_collections')->nullOnDelete();
            $table->string('tracking_number', 30)->nullable()->after('source');
            $table->string('customer_name', 120)->nullable()->after('tracking_number');
            $table->string('customer_phone', 20)->nullable()->after('customer_name');
        });

        // Fix customers: drop global phone unique, add compound unique
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['phone']);
            $table->unique(['user_id','phone'], 'customers_user_phone_unique');
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['collection_id']);
            $table->dropColumn(['collection_id','tracking_number','customer_name','customer_phone']);
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique('customers_user_phone_unique');
            $table->unique('phone');
        });
    }
};
