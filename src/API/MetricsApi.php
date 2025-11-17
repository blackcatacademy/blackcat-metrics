<?php

declare(strict_types=1);

namespace BlackCat\Metrics\API;

use BlackCat\Metrics\Registry\MetricsRegistry;
use BlackCat\Metrics\Telemetry\MetricsCollector;

final class MetricsApi
{
    public function __construct(
        private readonly MetricsRegistry $registry,
        private readonly MetricsCollector $collector
    ) {
    }

    public function render(): string
    {
        $lines = [];
        foreach ($this->collector->export() as $metric => $value) {
            $lines[] = sprintf('blackcat_%s %s', $metric, $value);
        }

        return implode("\n", $lines) . "\n";
    }
}
