<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Contracts\Config\Repository;
use Tequia\AboutPlus\Contracts\AboutSection;
use Tequia\AboutPlus\Support\Formatter;

class CacheSection implements AboutSection
{
    public function __construct(
        private readonly Repository $config,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'cache';
    }

    public function label(): string
    {
        return 'Cache';
    }

    public function render(): array
    {
        $store = (string) $this->config->get('cache.default');

        return [
            'Store' => $this->formatter->fallback($store),
            'Driver' => $this->formatter->fallback($this->config->get("cache.stores.{$store}.driver")),
            'Prefix' => $this->formatter->fallback($this->config->get('cache.prefix')),
        ];
    }
}
