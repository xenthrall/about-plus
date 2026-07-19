<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Contracts\Foundation\Application;
use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Support\CommandRunner;
use Tequia\AboutPlus\Support\Formatter;

class FrameworkSection implements HasCompactView
{
    public function __construct(
        private readonly Application $app,
        private readonly CommandRunner $runner,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'framework';
    }

    public function label(): string
    {
        return 'Framework';
    }

    public function render(): array
    {
        return [
            'Laravel' => $this->app->version(),
            'PHP' => PHP_VERSION,
            'Composer' => $this->formatter->fallback($this->composerVersion()),
            'Config cached' => $this->formatter->boolean($this->app->configurationIsCached()),
            'Routes cached' => $this->formatter->boolean($this->app->routesAreCached()),
            'Events cached' => $this->formatter->boolean($this->app->eventsAreCached()),
        ];
    }

    public function compactKeys(): array
    {
        return ['Laravel', 'PHP', 'Composer'];
    }

    /**
     * Parse the version out of `Composer version 2.8.12 2025-09-19 13:41:59`.
     */
    private function composerVersion(): ?string
    {
        $output = $this->runner->run(['composer', '--version', '--no-ansi']);

        if ($output === null) {
            return null;
        }

        return preg_match('/(\d+\.\d+\.\d+)/', $output, $matches) === 1
            ? $matches[1]
            : null;
    }
}
