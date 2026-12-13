<?php

namespace App\Enums;

enum TenderWaiverStep: string
{
    case Manager = 'manager';
    case Commercial = 'commercial';
    case Legal = 'legal';
    case Ceo = 'ceo';
    case Finance = 'finance';

    public function label(): string
    {
        return match ($this) {
            self::Manager => 'مدیر مستقیم',
            self::Commercial => 'مدیر بازرگانی',
            self::Legal => 'حقوقی',
            self::Ceo => 'مدیرعامل',
            self::Finance => 'اقدام مالی',
        };
    }
}
