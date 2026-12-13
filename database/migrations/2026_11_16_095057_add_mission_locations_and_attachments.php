<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_provinces', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('mission_cities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('province_id')
                ->constrained('mission_provinces');

            $table->string('name', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['province_id', 'name']);
        });

        Schema::create('mission_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_request_id')
                ->constrained('mission_requests');

            $table->foreignId('uploaded_by')
                ->constrained('users');

            $table->string('original_name');
            $table->string('disk', 50)->default('local');
            $table->string('path', 500);
            $table->string('mime_type', 150);
            $table->unsignedBigInteger('size');

            // ثبت نسخه‌ای که فایل اولین بار همراه آن ارسال شده است.
            // فایل ارسال‌شده نباید مانند پیوست پیش‌نویس حذف شود.
            $table->unsignedInteger('submitted_version')->nullable();

            $table->timestamps();

            $table->index([
                'mission_request_id',
                'submitted_version',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_attachments');
        Schema::dropIfExists('mission_cities');
        Schema::dropIfExists('mission_provinces');
    }
};
