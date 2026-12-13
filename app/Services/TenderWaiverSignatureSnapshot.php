<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class TenderWaiverSignatureSnapshot
{
    public function capture(User $signer): string
    {
        $disk = Storage::disk('signatures');
        $source = $signer->signature_path;

        if (! is_string($source) || trim($source) === '') {
            $this->fail(
                'ابتدا از بخش «امضای من»، تصویر امضای خود را ثبت کنید.'
            );
        }

        if (! $disk->exists($source)) {
            $this->fail(
                'فایل امضای شما در دسترس نیست. '
                . 'لطفاً تصویر امضا را دوباره ثبت کنید.'
            );
        }

        $contents = $disk->get($source);

        if (! is_string($contents) || $contents === '') {
            $this->fail('خواندن فایل امضا امکان‌پذیر نیست.');
        }

        $image = @getimagesizefromstring($contents);
        $mime = is_array($image) ? ($image['mime'] ?? null) : null;

        $extension = match ($mime) {
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            default => null,
        };

        if ($extension === null) {
            $this->fail('تصویر امضا باید از نوع PNG یا JPEG باشد.');
        }

        /*
         * آدرس مستقل از فایل پروفایل و مبتنی بر محتوای تصویر است.
         * تصویر یکسان می‌تواند بین چند اقدام مشترک باشد،
         * ولی تغییر تصویر، مسیر جدیدی تولید می‌کند.
         */
        $hash = hash('sha256', $contents);

        $snapshot = sprintf(
            'snapshots/%s/%s.%s',
            $signer->getKey(),
            $hash,
            $extension
        );

        if (! $disk->exists($snapshot)) {
            if (! $disk->put($snapshot, $contents)) {
                throw new RuntimeException(
                    'ذخیره نسخه مستقل امضا انجام نشد.'
                );
            }
        }

        return $snapshot;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'workflow' => $message,
        ]);
    }
}
