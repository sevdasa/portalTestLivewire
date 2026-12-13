<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // مجوز مستقل مدیریت تنظیمات مأموریت
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_manage_mission_settings')
                ->default(false);
        });

        // مسئولان هر نسخه از فرم
        Schema::create('mission_settings', function (Blueprint $table) {
            $table->id();

            $table->string('variant', 3)->unique();

            $table->foreignId('deputy_id')
                ->nullable()
                ->constrained('users');

            $table->foreignId('hr_id')
                ->constrained('users');

            $table->foreignId('ceo_id')
                ->constrained('users');

            $table->foreignId('updated_by')
                ->constrained('users');

            $table->timestamps();
        });

        // کاربران مدیر ارشد؛ مشترک بین دو نسخه
        Schema::create('mission_senior_users', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->primary()
                ->constrained('users');
        });

        // درخواست اصلی و اطلاعات قابل ویرایش پیش‌نویس
        Schema::create('mission_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requester_id')
                ->constrained('users');

            $table->string('status', 30)
                ->default('draft');

            $table->unsignedInteger('current_version')
                ->default(0);

            $table->longText('draft_data');

            $table->timestamps();

            $table->index(['requester_id', 'status']);
        });

        // نسخه مستقل در هر بار ارسال
        Schema::create('mission_revisions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_request_id')
                ->constrained('mission_requests');

            $table->unsignedInteger('version');

            $table->string('variant', 3);

            // تشخیص مدیر ارشد بودن در زمان ارسال
            $table->boolean('is_senior');

            // اطلاعات فرم و برنامه تأیید در زمان ارسال
            $table->longText('form_data');
            $table->longText('approval_plan');

            // اطلاعات و امضای مستقل درخواست‌دهنده
            $table->string('requester_name');
            $table->string('requester_signature_path');

            // مسئول منابع انسانیِ ثابت این نسخه
            $table->foreignId('hr_id')
                ->constrained('users');

            $table->string('hr_name');

            $table->timestamp('submitted_at');

            // اطلاعات سفر و صدور حکم
            $table->longText('travel_data')->nullable();

            $table->string('issuer_name')->nullable();
            $table->string('issuer_signature_path')->nullable();

            $table->timestamp('issued_at')->nullable();

            // رسید دریافت حکم توسط مأمور
            $table->string('receipt_signature_path')->nullable();

            $table->timestamp('received_at')->nullable();

            $table->timestamps();

            $table->unique(['mission_request_id', 'version']);
        });

        // مراحل تأیید هر نسخه
        Schema::create('mission_tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_revision_id')
                ->constrained('mission_revisions');

            $table->unsignedInteger('position');

            $table->string('step', 30);

            $table->foreignId('assignee_id')
                ->constrained('users');

            // نام مسئول در زمان ارسال
            $table->string('assignee_name');

            $table->string('status', 30);

            // نام و امضا در زمان اقدام
            $table->string('actor_name')->nullable();
            $table->string('signature_path')->nullable();

            $table->text('comment')->nullable();

            $table->timestamp('acted_at')->nullable();

            $table->timestamps();

            $table->unique(['mission_revision_id', 'position']);

            $table->index(['assignee_id', 'status']);
        });

        // تاریخچه اقدامات
        Schema::create('mission_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_request_id')
                ->constrained('mission_requests');

            $table->foreignId('mission_revision_id')
                ->nullable()
                ->constrained('mission_revisions');

            $table->foreignId('actor_id')
                ->constrained('users');

            $table->string('actor_name');

            $table->string('action', 40);

            $table->text('comment')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // ترتیب حذف باید برعکس وابستگی جدول‌ها باشد.
        Schema::dropIfExists('mission_events');
        Schema::dropIfExists('mission_tasks');
        Schema::dropIfExists('mission_revisions');
        Schema::dropIfExists('mission_requests');
        Schema::dropIfExists('mission_senior_users');
        Schema::dropIfExists('mission_settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('can_manage_mission_settings');
        });
    }
};
