<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // هویت پایدار کاربر در Active Directory
            $table->string('ad_guid', 36)->nullable();
            $table->string('ad_username', 100)->nullable();
            $table->text('ad_dn')->nullable();

            // مدیر مستقیم؛ کاربران محلی قدیمی می‌توانند بدون مدیر باشند.
            $table->foreignId('manager_id')->nullable();
            $table->foreign('manager_id')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();

            // این نقش فقط توسط مدیر سامانه تعیین می‌شود.
            $table->boolean('is_purchase_officer')->default(false);

            $table->timestamp('ad_synced_at')->nullable();
        });

        // SQL Server برای ستون nullable به filtered unique index نیاز دارد.
        DB::statement(
            'CREATE UNIQUE INDEX users_ad_guid_unique
             ON users (ad_guid)
             WHERE ad_guid IS NOT NULL'
        );

        Schema::table('purchase_requests', function (Blueprint $table) {
            // nullable برای حفظ درخواست‌های قدیمی بدون مالک
            $table->foreignId('requester_id')->nullable();
            $table->foreign('requester_id')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
        });

        Schema::create('purchase_tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('purchase_request_id')
                ->constrained('purchase_requests')
                ->noActionOnDelete();

            $table->foreignId('assignee_id')
                ->constrained('users')
                ->noActionOnDelete();

            // manager_approval یا purchasing
            $table->string('step', 40);

            // pending, approved, rejected, returned, completed
            $table->string('status', 30)->default('pending');

            $table->text('comment')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();

            $table->index(
                ['assignee_id', 'status'],
                'purchase_tasks_inbox_index'
            );
        });

        // هر درخواست در هر لحظه فقط یک کار فعال داشته باشد.
        DB::statement(
            "CREATE UNIQUE INDEX purchase_tasks_one_pending
             ON purchase_tasks (purchase_request_id)
             WHERE status = 'pending'"
        );

        Schema::create('purchase_request_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('purchase_request_id')
                ->constrained('purchase_requests')
                ->noActionOnDelete();

            $table->foreignId('actor_id')->nullable();
            $table->foreign('actor_id')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();

            $table->foreignId('recipient_id')->nullable();
            $table->foreign('recipient_id')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();

            $table->string('action', 50);
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        Schema::create('purchase_alerts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->noActionOnDelete();

            $table->foreignId('purchase_request_id')
                ->constrained('purchase_requests')
                ->noActionOnDelete();

            $table->string('message', 500);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(
                ['user_id', 'read_at'],
                'purchase_alerts_unread_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_alerts');
        Schema::dropIfExists('purchase_request_events');
        Schema::dropIfExists('purchase_tasks');

        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->dropForeign(['requester_id']);
            $table->dropColumn([
                'requester_id',
                'submitted_at',
                'completed_at',
            ]);
        });

        DB::statement('DROP INDEX users_ad_guid_unique ON users');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
            $table->dropColumn([
                'ad_guid',
                'ad_username',
                'ad_dn',
                'manager_id',
                'is_purchase_officer',
                'ad_synced_at',
            ]);
        });
    }
};
