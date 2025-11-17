<?php

declare(strict_types=1);

namespace BlackCat\Metrics\Config;

use InvalidArgumentException;

final class MetricsConfig
{
    /**
     * @param array<string,mixed> $definitions
     */
    public function __construct(
        private readonly array $definitions,
        private readonly string $storagePath,
        private readonly ?string $telemetryFile
    ) {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Metrics config not found: {$path}");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $payload = match ($ext) {
            'php' => require $path,
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'yml', 'yaml' => self::parseYaml($path),
            default => throw new InvalidArgumentException("Unsupported config format: {$ext}"),
        };

        if (!is_array($payload)) {
            throw new InvalidArgumentException("Metrics config must return array: {$path}");
        }

        $profileEnv = self::loadProfileEnv($payload);
        $payload = self::resolvePlaceholders($payload, $profileEnv);

        return new self(
            $payload['metrics'] ?? [],
            (string) ($payload['storage_path'] ?? sys_get_temp_dir() . '/blackcat-metrics'),
            isset($payload['telemetry']['prometheus_file']) ? (string) $payload['telemetry']['prometheus_file'] : null
        );
    }

    /**
     * @return array<string,mixed>
     */
    public function definitions(): array
    {
        return $this->definitions;
    }

    public function storagePath(): string
    {
        return $this->storagePath;
    }

    public function telemetryFile(): ?string
    {
        return $this->telemetryFile;
    }

    private static function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('ext-yaml required to parse metrics YAML config');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException("Invalid YAML config: {$path}");
        }

        return $parsed;
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private static function resolvePlaceholders(mixed $value, array $profileEnv): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $m)) {
                return $profileEnv[$m[1]] ?? getenv($m[1]) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $m)) {
                return is_file($m[1]) ? trim((string) file_get_contents($m[1])) : '';
            }
            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolvePlaceholders($inner, $profileEnv);
            }
            return $resolved;
        }

        return $value;
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<string,string>
     */
    private static function loadProfileEnv(array $payload): array
    {
        $profile = $payload['config_profile'] ?? null;
        if (!is_array($profile)) {
            return [];
        }

        $file = $profile['file'] ?? null;
        if (!is_string($file) || !is_file($file)) {
            return [];
        }

        $environment = $profile['environment'] ?? null;
        $name = $profile['name'] ?? null;

        $autoload = dirname(__DIR__, 3) . '/blackcat-config/src/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }

        if (class_exists('\\BlackCat\\Config\\Config\\ProfileConfig')) {
            $profiles = \BlackCat\Config\Config\ProfileConfig::fromFile($file)->profiles();
            foreach ($profiles as $configProfile) {
                $match = ($name && $configProfile->name() === $name)
                    || ($environment && $configProfile->environment() === $environment);
                if ($match) {
                    return $configProfile->env();
                }
            }
        }

        $raw = require $file;
        if (!is_array($raw)) {
            return [];
        }

        foreach ($raw as $candidate) {
            $match = ($name && ($candidate['name'] ?? null) === $name)
                || ($environment && ($candidate['environment'] ?? null) === $environment);
            if ($match) {
                return $candidate['env'] ?? [];
            }
        }

        return [];
    }
}
