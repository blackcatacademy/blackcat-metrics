<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use BlackCat\Metrics\Config\MetricsConfig;
use BlackCat\Metrics\Reporter\MetricsReporter;
use BlackCat\Metrics\Telemetry\MetricsCollector;

$config = MetricsConfig::fromFile(__DIR__ . '/../config/example.metrics.php');
$collector = new MetricsCollector(null);
$reporter = new MetricsReporter($config, $collector);

$reporter->record('auth_uptime', ['value' => 99.95]);
$metrics = $reporter->metrics();
assert(isset($metrics['auth_uptime_total']));

$logFile = $config->storagePath() . '/auth_uptime.ndjson';
assert(is_file($logFile));

echo "Metrics smoke test ok\n";
