<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MissionLocationsSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = $this->readJson(
            database_path('data/iran/provinces.json')
        );

        $cities = $this->readJson(
            database_path('data/iran/cities.json')
        );

        if (count($provinces) !== 31 || count($cities) < 1000) {
            throw new RuntimeException(
                'فایل‌های استان و شهر ناقص یا نامعتبر هستند.'
            );
        }

        // بررسی داده‌ها قبل از تغییر دیتابیس
        $sourceProvinceIds = [];

        foreach ($provinces as $province) {
            if (
                ! isset($province['id'], $province['name'])
                || trim((string) $province['name']) === ''
            ) {
                throw new RuntimeException('رکورد استان نامعتبر است.');
            }

            $sourceProvinceIds[(string) $province['id']] = true;
        }

        foreach ($cities as $city) {
            if (
                ! isset($city['name'], $city['ostan'])
                || trim((string) $city['name']) === ''
                || ! isset($sourceProvinceIds[(string) $city['ostan']])
            ) {
                throw new RuntimeException('رکورد شهر نامعتبر است.');
            }
        }

        DB::transaction(function () use ($provinces, $cities) {
            $provinceMap = [];
            $now = now();

            foreach ($provinces as $province) {
                $name = trim($province['name']);

                $databaseId = DB::table('mission_provinces')
                    ->where('name', $name)
                    ->value('id');

                if ($databaseId === null) {
                    $databaseId = DB::table('mission_provinces')
                        ->insertGetId([
                            'name' => $name,
                            'is_active' => true,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                }

                // شناسه‌های فایل با شناسه‌های دیتابیس یکی فرض نمی‌شوند.
                $provinceMap[(string) $province['id']] = $databaseId;
            }

            foreach ($cities as $city) {
                $provinceId = $provinceMap[(string) $city['ostan']];
                $name = trim($city['name']);

                $exists = DB::table('mission_cities')
                    ->where('province_id', $provinceId)
                    ->where('name', $name)
                    ->exists();

                if (! $exists) {
                    DB::table('mission_cities')->insert([
                        'province_id' => $provinceId,
                        'name' => $name,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }, 3);

        $this->command?->info(
            'اطلاعات استان‌ها و شهرها وارد شد؛ رکوردهای موجود حفظ شدند.'
        );

        $this->command?->info(
            'Provinces: '.DB::table('mission_provinces')->count()
            .' | Cities: '.DB::table('mission_cities')->count()
        );
    }

    private function readJson(string $path): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException(
                "فایل داده وجود ندارد یا قابل خواندن نیست: {$path}"
            );
        }

        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new RuntimeException("خواندن فایل ناموفق بود: {$path}");
        }

        $data = json_decode(
            $contents,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (! is_array($data) || ! array_is_list($data)) {
            throw new RuntimeException("ساختار فایل نامعتبر است: {$path}");
        }

        return $data;
    }
}
