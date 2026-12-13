<?php

return [
    'steps' => [
        'manager' => 'مدیر مستقیم',
        'commercial' => 'مدیر بازرگانی',
        'legal' => 'حقوقی',
        'ceo' => 'مدیرعامل',
        'finance' => 'اقدام مالی',
    ],

    'task_statuses' => [
        'waiting' => 'منتظر مرحله قبل',
        'pending' => 'منتظر اقدام',
        'approved' => 'تأیید شده',
        'returned' => 'برگشت برای اصلاح',
        'rejected' => 'رد شده',
        'cancelled' => 'لغو شده',
    ],

    'statuses' => [
        'draft' => 'پیش‌نویس / در حال اصلاح',
        'submitted' => 'در گردش تأیید',
        'approved' => 'تأیید نهایی',
        'finance_pending' => 'ارجاع‌شده به مالی',
        'completed' => 'پایان‌یافته',
        'rejected' => 'رد شده',
    ],

    'reasons' => [
        'continuity' => 'ضرورت تداوم خدمات و جلوگیری از وقفه در فعالیت‌ها',
        'technical' => 'وجود شرایط خاص فنی یا محدودیت تأمین‌کننده',
        'other' => 'سایر دلایل مطابق گزارش توجیهی زیر',
    ],

    'actions' => [
        'submitted' => 'ارسال درخواست',
        'approved' => 'تأیید',
        'returned' => 'برگشت برای اصلاح',
        'rejected' => 'رد',
    ],
];
