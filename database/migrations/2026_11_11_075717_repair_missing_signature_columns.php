<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'signature_path')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('signature_path')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'signature_updated_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('signature_updated_at')->nullable();
            });
        }

        if (! Schema::hasColumn('tender_waiver_tasks', 'actor_signature_path')) {
            Schema::table('tender_waiver_tasks', function (Blueprint $table) {
                $table->string('actor_signature_path')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Intentionally non-destructive:
        // rolling back this repair must not delete signature data.
    }
};
