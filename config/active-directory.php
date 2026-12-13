<?php

return [
    'host' => env('AD_HOST', 'dc01.lab.test'),
    'port' => (int) env('AD_PORT', 636),

    'base_dn' => env('AD_BASE_DN', 'DC=lab,DC=test'),

    // حساب فقط‌خواندنی برای جست‌وجوی کاربران و مدیر آن‌ها
    'bind_username' => env('AD_BIND_USERNAME'),
    'bind_password' => env('AD_BIND_PASSWORD'),

    'ca_file' => env(
        'AD_CA_FILE',
        '/usr/local/share/ca-certificates/dc01-ldaps.crt'
    ),

    'timeout' => 10,
];
