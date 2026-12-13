<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tender_waiver_revisions', function (Blueprint $table) {
            $table->string('requester_name')->nullable();
            $table->string('requester_signature_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tender_waiver_revisions', function (Blueprint $table) {
            $table->dropColumn([
                'requester_name',
                'requester_signature_path',
            ]);
        });
    }
};
