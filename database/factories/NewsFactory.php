<?php

namespace Database\Factories;

use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        $faker = \Faker\Factory::create('fa_IR');

        return [
            // category_id و author_id هنگام اجرا تعیین می‌شوند.
            'title' => '[آزمایشی] '.$faker->sentence(6),
            'summary' => $faker->realText(180),
            'body' => implode("\n\n", [
                'این خبر صرفاً برای آزمایش ماژول اخبار ساخته شده است.',
                $faker->realText(500),
                $faker->realText(500),
            ]),
            'image_path' => null,
            'status' => 'draft',
            'is_featured' => false,
            'published_at' => null,
        ];
    }
}
