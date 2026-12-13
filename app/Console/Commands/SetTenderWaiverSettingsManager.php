<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetTenderWaiverSettingsManager extends Command
{
    protected $signature = 'tender-waiver:settings-manager
        {user : Local user ID}
        {--revoke : Revoke the permission}';

    protected $description =
        'Grant or revoke permission to manage tender waiver settings';

    public function handle(): int
    {
        $id = filter_var(
            $this->argument('user'),
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]],
        );

        if ($id === false) {
            $this->error('شناسهٔ کاربر باید عدد صحیح مثبت باشد.');

            return self::FAILURE;
        }

        $user = User::query()->find($id);

        if ($user === null) {
            $this->error('کاربر پیدا نشد.');

            return self::FAILURE;
        }

        $grant = ! $this->option('revoke');

        $this->table(
            ['شناسه', 'نام', 'ایمیل', 'عملیات'],
            [[
                $user->getKey(),
                $user->name,
                $user->email,
                $grant ? 'اعطای مجوز' : 'لغو مجوز',
            ]],
        );

        if (! $this->confirm('این تغییر اعمال شود؟', false)) {
            $this->warn('عملیات لغو شد.');

            return self::SUCCESS;
        }

        $user->can_manage_tender_waiver_settings = $grant;
        $user->save();

        $this->info('مجوز با موفقیت به‌روزرسانی شد.');

        return self::SUCCESS;
    }
}
