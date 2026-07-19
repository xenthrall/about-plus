<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Support\FileCounter;
use Tequia\AboutPlus\Support\Formatter;

class DatabaseSection implements HasCompactView
{
    /**
     * Driver identifiers do not make for a pretty dashboard.
     */
    private const DRIVER_NAMES = [
        'mysql' => 'MySQL',
        'mariadb' => 'MariaDB',
        'pgsql' => 'PostgreSQL',
        'sqlite' => 'SQLite',
        'sqlsrv' => 'SQL Server',
    ];

    public function __construct(
        private readonly Application $app,
        private readonly Repository $config,
        private readonly FileCounter $files,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'database';
    }

    public function label(): string
    {
        return 'Database';
    }

    public function render(): array
    {
        $connection = (string) $this->config->get('database.default');
        $driver = (string) $this->config->get("database.connections.{$connection}.driver");

        return [
            'Connection' => $this->formatter->fallback($connection),
            'Driver' => $this->formatter->fallback(self::DRIVER_NAMES[$driver] ?? $driver),
            'Database' => $this->formatter->fallback($this->databaseName($connection)),
            'Migrations' => $this->files->count([$this->app->databasePath('migrations')]),
            'Seeders' => $this->files->count([$this->app->databasePath('seeders')]),
            'Factories' => $this->files->count([$this->app->databasePath('factories')]),
        ];
    }

    public function compactKeys(): array
    {
        return ['Driver', 'Database', 'Migrations'];
    }

    /**
     * SQLite reports a path; show just the file name to keep the line short.
     */
    private function databaseName(string $connection): ?string
    {
        $database = $this->config->get("database.connections.{$connection}.database");

        if (! is_string($database) || $database === '') {
            return null;
        }

        return str_contains($database, DIRECTORY_SEPARATOR)
            ? basename($database)
            : $database;
    }
}
