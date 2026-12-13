<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'purchase_requests',
        'purchase_request_items',
        'purchase_tasks',
        'purchase_alerts',
        'purchase_request_events',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $tableName) {
            if (! Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }
    }

    public function down(): void
    {
        // حذف ستون، سابقهٔ حذف نرم را از بین می‌برد.
        // برای جلوگیری از rollback مخرب، برگشت خودکار مسدود است.
        throw new \RuntimeException(
            'This migration requires a reviewed manual rollback to preserve soft-delete history.'
        );
    }
};
