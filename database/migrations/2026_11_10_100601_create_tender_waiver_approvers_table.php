<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tender_waiver_approvers', function (Blueprint $table) {
            $table->id();

            $table->string('role', 32);
            $table->bigInteger('user_id');
            $table->bigInteger('updated_by');

            $table->timestamps();

            $table->unique('role', 'twa_role_unique');
            $table->index('user_id', 'twa_user_index');
            $table->index('updated_by', 'twa_updated_by_index');

            $table->foreign('user_id', 'twa_user_fk')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();

            $table->foreign('updated_by', 'twa_updated_by_fk')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tender_waiver_approvers');
    }
};
