<?php

declare(strict_types=1);

namespace BlackCat\Metrics\Telemetry;

final class MetricsCollector
{
    /**
     * @var array<string,int>
     */
    private array $counters = [];

    public function __construct(private readonly ?string $prometheusFile = null)
    {
    }

    public function increment(string $name, int $value = 1): void
    {
        $this->counters[$name] = ($this->counters[$name] ?? 0) + $value;
        $this->flush();
    }

    /**
     * @return array<string,int>
     */
    public function export(): array
    {
        return $this->counters;
    }

    private function flush(): void
    {
        if ($this->prometheusFile === null) {
            return;
        }

        if (!is_dir(dirname($this->prometheusFile))) {
            mkdir(dirname($this->prometheusFile), 0777, true);
        }

        $lines = [];
        foreach ($this->counters as $name => $value) {
            $lines[] = sprintf('%s %d', $name, $value);
        }

        file_put_contents($this->prometheusFile, implode("\n", $lines));
    }
}
