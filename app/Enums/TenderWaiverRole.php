<?php

namespace App\Enums;

enum TenderWaiverRole: string
{
    case Commercial = 'commercial';
    case Legal = 'legal';
    case Ceo = 'ceo';

    public function label(): string
    {
        return match ($this) {
            self::Commercial => 'مدیر بازرگانی',
            self::Legal => 'حقوقی',
            self::Ceo => 'مدیرعامل',
        };
    }
}
