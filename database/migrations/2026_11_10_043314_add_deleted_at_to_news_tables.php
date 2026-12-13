<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('news', 'deleted_at')) {
            Schema::table('news', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (! Schema::hasColumn('news_categories', 'deleted_at')) {
            Schema::table('news_categories', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        // عمداً حذف نمی‌کنیم؛ rollback نباید اطلاعات حذف نرم را از بین ببرد.
    }
};
