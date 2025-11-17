<?php

declare(strict_types=1);

namespace BlackCat\Metrics\Registry;

final class MetricsRegistry
{
    /**
     * @var array<string,array<string,mixed>>
     */
    private array $definitions;

    /**
     * @param array<string,mixed> $definitions
     */
    public function __construct(array $definitions)
    {
        $this->definitions = $definitions;
    }

    /**
     * @return array<string,mixed>
     */
    public function all(): array
    {
        return $this->definitions;
    }
}
