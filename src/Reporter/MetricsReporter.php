<?php

declare(strict_types=1);

namespace BlackCat\Metrics\Reporter;

use BlackCat\Metrics\Config\MetricsConfig;
use BlackCat\Metrics\Telemetry\MetricsCollector;
use DateTimeImmutable;

final class MetricsReporter
{
    public function __construct(
        private readonly MetricsConfig $config,
        private readonly MetricsCollector $collector
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public function record(string $metric, array $payload): void
    {
        $definitions = $this->config->definitions();
        if (!isset($definitions[$metric])) {
            throw new \InvalidArgumentException("Unknown metric {$metric}");
        }

        $this->collector->increment($metric . '_total');
        $this->appendLog($metric, $payload);
    }

    /**
     * @return array<string,int>
     */
    public function metrics(): array
    {
        return $this->collector->export();
    }

    /**
     * @param array<string,mixed> $payload
     */
    private function appendLog(string $metric, array $payload): void
    {
        $path = $this->config->storagePath();
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
        $file = $path . '/' . $metric . '.ndjson';
        $entry = [
            'metric' => $metric,
            'timestamp' => (new DateTimeImmutable())->format(DATE_ATOM),
            'payload' => $payload,
        ];
        file_put_contents($file, json_encode($entry) . PHP_EOL, FILE_APPEND);
    }
}
