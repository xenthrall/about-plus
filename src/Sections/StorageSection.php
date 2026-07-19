<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Support\DirectorySize;
use Tequia\AboutPlus\Support\Formatter;

class StorageSection implements HasCompactView
{
    public function __construct(
        private readonly Application $app,
        private readonly Repository $config,
        private readonly DirectorySize $size,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'storage';
    }

    public function label(): string
    {
        return 'Storage';
    }

    public function render(): array
    {
        return [
            'Default disk' => $this->formatter->fallback($this->config->get('filesystems.default')),
            'storage/app' => $this->sizeOf($this->app->storagePath('app')),
            'storage/logs' => $this->sizeOf($this->app->storagePath('logs')),
            'storage/framework' => $this->sizeOf($this->app->storagePath('framework')),
            'bootstrap/cache' => $this->sizeOf($this->app->bootstrapPath('cache')),
        ];
    }

    public function compactKeys(): array
    {
        return ['storage/app', 'storage/logs'];
    }

    private function sizeOf(string $directory): string
    {
        $bytes = $this->size->of($directory);

        return $bytes === null
            ? Formatter::NOT_AVAILABLE
            : $this->formatter->bytes($bytes);
    }
}
