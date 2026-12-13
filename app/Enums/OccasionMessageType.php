<?php

namespace App\Enums;

enum OccasionMessageType: string
{
    case Birthday = 'birthday';
    case Congratulations = 'congratulations';
    case Condolence = 'condolence';

    public function label(): string
    {
        return match ($this) {
            self::Birthday => 'تبریک تولد',
            self::Congratulations => 'تبریک',
            self::Condolence => 'تسلیت',
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $type) {
            $options[$type->value] = $type->label();
        }

        return $options;
    }
}
