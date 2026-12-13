<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Database\Factories\NewsFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NewsSmokeTestSeeder extends Seeder
{
    public function run(): void
    {
        // مدل‌ها SoftDeletes دارند؛ ستون‌ها باید قبلاً اضافه شده باشند.
        foreach (['news', 'news_categories'] as $table) {
            if (! Schema::hasColumn($table, 'deleted_at')) {
                throw new \RuntimeException(
                    "ستون deleted_at در جدول {$table} موجود نیست. ابتدا migration حذف نرم اخبار را اجرا کنید."
                );
            }
        }

        // نویسنده از مدیران موجود اخبار انتخاب می‌شود.
        $author = User::query()
            ->where('can_manage_news', true)
            ->orderBy('id')
            ->first();

        if (! $author) {
            throw new \RuntimeException(
                'هیچ کاربری مجوز مدیریت اخبار ندارد؛ ابتدا با news:manager به حساب موردنظر مجوز بدهید.'
            );
        }

        $results = DB::transaction(function () use ($author) {
            $category = NewsCategory::firstOrCreate(
                ['name' => '[آزمایشی] تست ماژول اخبار'],
                ['is_active' => true],
            );

            $samples = [
                [
                    'title' => '[آزمایشی NEWS-SMOKE-01] گزارش فعالیت‌های شرکت',
                    'status' => 'published',
                    'is_featured' => true,
                    'published_at' => now()->subMinute(),
                ],
                [
                    'title' => '[آزمایشی NEWS-SMOKE-02] پیش‌نویس اطلاعیهٔ داخلی',
                    'status' => 'draft',
                    'is_featured' => false,
                    'published_at' => null,
                ],
            ];

            $results = [];

            foreach ($samples as $sample) {
                // اجرای دوباره، همین خبرها را تکراری ایجاد نمی‌کند.
                $existing = News::withTrashed()
                    ->where('title', $sample['title'])
                    ->first();

                if ($existing) {
                    $results[] = [
                        $existing->id,
                        $existing->title,
                        'از قبل موجود؛ بدون تغییر',
                    ];

                    continue;
                }

                $news = NewsFactory::new()->create(array_merge(
                    [
                        'category_id' => $category->id,
                        'author_id' => $author->id,
                        'updated_by' => $author->id,
                    ],
                    $sample,
                ));

                $results[] = [
                    $news->id,
                    $news->title,
                    $news->status,
                ];
            }

            return $results;
        });

        $this->command->info('نویسنده: '.$author->name);
        $this->command->table(
            ['شناسه', 'عنوان', 'وضعیت'],
            $results,
        );
    }
}
