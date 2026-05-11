<?php

declare(strict_types=1);

return [
    'api_rate_limit'         => env('API_RATE_LIMIT', 60),
    'rates_cache_ttl'        => (int) env('RATES_CACHE_TTL', 900),
    'banks_cache_ttl'        => (int) env('BANKS_CACHE_TTL', 3600),
    'branches_cache_ttl'     => (int) env('BRANCHES_CACHE_TTL', 3600),
    'rate_change_threshold'  => (float) env('RATE_CHANGE_THRESHOLD', 5.0),

    'integrations' => [
        'minfin' => [
            'base_url' => env('MINFIN_API_BASE_URL', 'https://minfin.com.ua/api/currency'),
            'timeout'  => 15,
        ],
        'nbu' => [
            'base_url' => env('NBU_API_BASE_URL', 'https://bank.gov.ua/NBUStatService/v1/statdirectory'),
            'timeout'  => 15,
        ],
        'finance_ua' => [
            'base_url' => env('FINANCE_UA_API_BASE_URL', 'https://finance.ua'),
            'timeout'  => 20,
        ],
    ],
];
