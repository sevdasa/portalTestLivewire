<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class AdUserSync
{
    public function sync(array $profile): User
    {
        return DB::transaction(function () use ($profile) {
            $managerProfile = $profile['manager'] ?? null;

            if (
                $managerProfile !== null
                && $managerProfile['ad_guid'] === $profile['ad_guid']
            ) {
                throw new RuntimeException(
                    'کاربر در AD به‌عنوان مدیر خودش ثبت شده است.'
                );
            }

            $manager = $managerProfile !== null
                ? $this->saveProfile($managerProfile)
                : null;

            $user = $this->saveProfile($profile);

            $user->manager_id = $manager?->id;
            $user->save();

            return $user;
        });
    }

    private function saveProfile(array $profile): User
    {
        $guid = $profile['ad_guid'] ?? null;
        $username = $profile['username'] ?? null;

        if (! $guid || ! $username) {
            throw new RuntimeException('اطلاعات هویتی AD کامل نیست.');
        }

        // هویت بر اساس GUID است، نه ایمیل قابل‌تغییر.
        $user = User::query()
            ->where('ad_guid', $guid)
            ->lockForUpdate()
            ->first();

        $isNew = $user === null;

        if ($isNew) {
            $user = new User();

            // رمز تصادفی محلی؛ هرگز رمز واقعی AD را ذخیره نمی‌کنیم.
            $user->password = Hash::make(Str::random(64));
            $user->is_purchase_officer = false;
        }

        $email = trim((string) ($profile['email'] ?? ''));

        if ($email === '') {
            // مقدار داخلی برای ستون email؛ آدرس ارسال ایمیل نیست.
            $email = "ad-{$guid}@users.invalid";
        } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('آدرس ایمیل ثبت‌شده در AD معتبر نیست.');
        }

        $emailOwner = User::query()
            ->where('email', $email)
            ->first();

        if (
            $emailOwner !== null
            && (
                $isNew
                || (string) $emailOwner->id !== (string) $user->id
            )
        ) {
            // حساب محلی را صرفاً با تطبیق ایمیل به AD متصل نمی‌کنیم.
            throw new RuntimeException(
                'ایمیل این کاربر قبلاً به حساب دیگری اختصاص یافته است؛ '
                .'تطبیق حساب باید توسط مدیر سامانه انجام شود.'
            );
        }

        $user->name = $profile['name'] ?: $username;
        $user->email = $email;
        $user->ad_guid = $guid;
        $user->ad_username = $username;
        $user->ad_dn = $profile['ad_dn'];
        $user->ad_synced_at = now();
        $user->save();

        return $user;
    }
}

