<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('signature_path')->nullable();
            $table->timestamp('signature_updated_at')->nullable();
        });

        Schema::table('tender_waiver_tasks', function (Blueprint $table) {
            $table->string('actor_signature_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tender_waiver_tasks', function (Blueprint $table) {
            $table->dropColumn('actor_signature_path');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'signature_path',
                'signature_updated_at',
            ]);
        });
    }
};
