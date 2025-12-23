<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Larafony\Framework\Config\Contracts\ConfigContract;
use Larafony\Framework\Config\ServiceProviders\ConfigServiceProvider;
use Larafony\Framework\Web\Application;

// Set up a minimal Application with Config for tests
$basePath = __DIR__;
$app = Application::instance($basePath);

// Create a simple in-memory config implementation for testing
$config = new class implements ConfigContract {
    private array $values = [];

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->values[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $this->values[$key] = $value;
    }

    public function has(string $key): bool
    {
        return isset($this->values[$key]);
    }

    public function all(): array
    {
        return $this->values;
    }

    public function loadConfig(): void
    {
        // No-op for tests
    }
};

$app->set(ConfigContract::class, $config);
