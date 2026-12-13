<?php

namespace App\Enums;

enum AnnouncementPublisherUnit: string
{
    case HSE = 'HSE';
    case HR = 'HR';
    case ICT = 'ICT';

    public function label(): string
    {
        return match ($this) {
            self::HSE => 'ایمنی، بهداشت و محیط زیست',
            self::HR => 'منابع انسانی',
            self::ICT => 'فناوری اطلاعات و ارتباطات',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $unit) {
            $options[$unit->value] = $unit->label();
        }

        return $options;
    }
}
