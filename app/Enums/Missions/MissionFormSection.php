<?php

namespace App\Enums\Missions;

enum MissionFormSection: string
{
    case Request = 'request';
    case Schedule = 'schedule';
    case Logistics = 'logistics';
    case Identity = 'identity';

    public function label(): string
    {
        return match ($this) {
            self::Request => 'مشخصات درخواست',
            self::Schedule => 'مقصد و زمان‌بندی',
            self::Logistics => 'حمل‌ونقل، اسکان و تنخواه',
            self::Identity => 'اطلاعات هویتی',
        };
    }

    /** @return list<string> */
    public function fieldKeys(): array
    {
        return match ($this) {
            self::Request => [
                'personnel_number',
                'addressed_to',
                'subject',
            ],
            self::Schedule => [
                'province_id',
                'city_id',
                'duration_days',
                'departure_date',
                'departure_period',
                'return_date',
                'return_period',
            ],
            self::Logistics => [
                'departure_transport',
                'departure_transport_other',
                'return_transport',
                'return_transport_other',
                'accommodation',
                'accommodation_other',
                'needs_advance',
                'advance_amount',
            ],
            self::Identity => [
                'national_id',
                'birth_date',
                'mobile',
            ],
        };
    }
}
