<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

it('creates the purchase schema in an isolated in-memory database', function () {
    expect(app()->environment())->toBe('testing');

    expect(DB::connection()->getDriverName())->toBe('sqlite');

    expect(DB::connection()->getDatabaseName())->toBe(':memory:');

    foreach ([
        'users',
        'purchase_requests',
        'purchase_request_items',
        'purchase_tasks',
        'purchase_request_events',
        'purchase_alerts',
    ] as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }

    expect(Schema::hasColumns('users', [
        'manager_id',
        'is_purchase_officer',
        'ad_guid',
    ]))->toBeTrue();
});
