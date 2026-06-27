<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // Add a plain index on user_id first so MySQL FK is satisfied
            // after we drop the unique that was covering it
            $table->index('user_id', 'settings_user_id_idx');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropUnique('settings_user_id_key_unique');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->string('group')->default('general')->after('user_id');
            $table->text('description')->nullable()->after('type');
            $table->boolean('is_encrypted')->default(false)->after('description');
            $table->unique(['user_id', 'group', 'key'], 'settings_user_group_key_unique');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->index('user_id', 'settings_user_id_idx_tmp');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropUnique('settings_user_group_key_unique');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['group', 'description', 'is_encrypted']);
            $table->unique(['user_id', 'key'], 'settings_user_id_key_unique');
            $table->dropIndex('settings_user_id_idx_tmp');
        });
    }
};
