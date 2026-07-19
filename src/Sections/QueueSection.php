<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Contracts\Config\Repository;
use Tequia\AboutPlus\Contracts\AboutSection;
use Tequia\AboutPlus\Support\Formatter;

class QueueSection implements AboutSection
{
    public function __construct(
        private readonly Repository $config,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'queue';
    }

    public function label(): string
    {
        return 'Queue';
    }

    public function render(): array
    {
        $connection = (string) $this->config->get('queue.default');

        return [
            'Connection' => $this->formatter->fallback($connection),
            'Driver' => $this->formatter->fallback($this->config->get("queue.connections.{$connection}.driver")),
            'Failed jobs' => $this->formatter->fallback($this->config->get('queue.failed.driver')),
        ];
    }
}
