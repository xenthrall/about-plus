<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Config\Repository;
use Symfony\Component\Console\Attribute\AsCommand;
use Tequia\AboutPlus\Console\DashboardRenderer;
use Tequia\AboutPlus\Dashboard;
use Tequia\AboutPlus\Support\Formatter;
use Tequia\AboutPlus\Support\SectionRegistry;

#[AsCommand(name: 'about:plus')]
class AboutPlusCommand extends Command
{
    protected $signature = 'about:plus
        {--json : Output the dashboard as JSON}
        {--compact : Render a shortened dashboard}
        {--only=* : Only render the given sections}
        {--except=* : Skip the given sections}';

    protected $description = 'Display a complete overview of the application';

    public function handle(
        SectionRegistry $registry,
        DashboardRenderer $renderer,
        Formatter $formatter,
        Repository $config,
    ): int {
        $startedAt = microtime(true);

        /** @var list<string> $only */
        $only = (array) $this->option('only');
        /** @var list<string> $except */
        $except = (array) $this->option('except');

        $dashboard = new Dashboard(
            $registry->filtered($only, $except),
            (bool) $this->option('compact'),
        );

        if ($dashboard->isEmpty()) {
            $this->components->error(sprintf(
                'No sections matched. Available sections: %s.',
                implode(', ', $registry->keys()),
            ));

            return self::FAILURE;
        }

        $this->option('json')
            ? $this->writeJson($dashboard, $startedAt)
            : $this->writeDashboard($dashboard, $renderer, $formatter, $config, $startedAt);

        return self::SUCCESS;
    }

    private function writeDashboard(
        Dashboard $dashboard,
        DashboardRenderer $renderer,
        Formatter $formatter,
        Repository $config,
        float $startedAt,
    ): void {
        $renderer->banner(
            $this->output,
            (string) $config->get('about-plus.title', 'ABOUT PLUS'),
            (string) $config->get('app.name'),
        );

        foreach ($dashboard->forDisplay() as $section) {
            $renderer->section($this->output, $section['label'], $section['entries']);
        }

        $renderer->footer(
            $this->output,
            $formatter->duration($this->elapsed($startedAt)),
            $formatter->bytes(memory_get_peak_usage(true)),
        );
    }

    private function writeJson(Dashboard $dashboard, float $startedAt): void
    {
        $this->output->writeln((string) json_encode(
            $dashboard->forJson() + [
                'meta' => [
                    'duration_ms' => round($this->elapsed($startedAt), 2),
                    'memory_bytes' => memory_get_peak_usage(true),
                ],
            ],
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
        ));
    }

    private function elapsed(float $startedAt): float
    {
        return (microtime(true) - $startedAt) * 1000;
    }
}
