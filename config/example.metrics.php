<?php

declare(strict_types=1);

return [
    'config_profile' => [
        'file' => dirname(__DIR__) . '/../blackcat-config/config/profiles.php',
        'environment' => 'development',
    ],
    'storage_path' => __DIR__ . '/../var',
    'telemetry' => [
        'prometheus_file' => __DIR__ . '/../var/metrics.prom',
    ],
    'metrics' => [
        'auth_uptime' => [
            'description' => 'Auth service uptime percentage',
            'target' => 99.9,
        ],
        'sync_latency_ms' => [
            'description' => 'Database sync latency (99th percentile)',
            'target' => 250,
        ],
        'security_incidents' => [
            'description' => 'Security incidents per month',
            'target' => 0,
        ],
    ],
];
