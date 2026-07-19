<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Support\Formatter;

class ApplicationSection implements HasCompactView
{
    public function __construct(
        private readonly Application $app,
        private readonly Repository $config,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'application';
    }

    public function label(): string
    {
        return 'Application';
    }

    public function render(): array
    {
        return [
            'Name' => $this->formatter->fallback($this->config->get('app.name')),
            'Environment' => $this->formatter->fallback($this->app->environment()),
            'Debug mode' => $this->formatter->boolean((bool) $this->config->get('app.debug')),
            'URL' => $this->formatter->fallback($this->config->get('app.url')),
            'Locale' => $this->formatter->fallback($this->config->get('app.locale')),
            'Maintenance' => $this->formatter->boolean($this->app->isDownForMaintenance()),
        ];
    }

    public function compactKeys(): array
    {
        return ['Name', 'Environment', 'Debug mode', 'URL'];
    }
}
