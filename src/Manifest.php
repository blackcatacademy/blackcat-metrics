<?php

declare(strict_types=1);

namespace BlackCat\Metrics;

/**
 * Auto-generated descriptor stub to anchor blackcat-metrics source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-metrics';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'KPIs & reporting portal.',
            'integrations' => 'Dashboards/APIs surfacing usage, uptime, compliance metrics.',
            'status' => 'bootstrap',
        ];
    }
}
