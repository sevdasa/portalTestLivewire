<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mission_settings', function (Blueprint $table) {
            $table->foreignId('hr_manager_id')->nullable()->constrained('users');
        });
    }

    public function down(): void
    {
        Schema::table('mission_settings', function (Blueprint $table) {
            $table->dropForeign(['hr_manager_id']);
            $table->dropColumn('hr_manager_id');
        });
    }
};
