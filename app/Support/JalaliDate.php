<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use IntlDateFormatter;

final class JalaliDate
{
    public static function format(DateTimeInterface|string|null $date, string $pattern = 'yyyy/MM/dd'): string
    {
        if ($date === null || (is_string($date) && trim($date) === '')) {
            return '—';
        }

        $tehran = new DateTimeZone('Asia/Tehran');
        $value = $date instanceof DateTimeInterface
            ? $date
            : new DateTimeImmutable(
                $date,
                preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) ? $tehran : new DateTimeZone(config('app.timezone', 'UTC')),
            );

        $formatter = new IntlDateFormatter(
            'fa_IR@calendar=persian;numbers=arabext',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            $tehran,
            IntlDateFormatter::TRADITIONAL,
            $pattern,
        );

        $result = $formatter->format($value);

        return $result === false ? '—' : $result;
    }
}
