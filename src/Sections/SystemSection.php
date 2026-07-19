<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Contracts\Config\Repository;
use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Support\Formatter;

class SystemSection implements HasCompactView
{
    public function __construct(
        private readonly Repository $config,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'system';
    }

    public function label(): string
    {
        return 'System';
    }

    public function render(): array
    {
        return [
            'Operating system' => php_uname('s').' '.php_uname('r'),
            'Architecture' => php_uname('m'),
            'PHP interface' => PHP_SAPI,
            'Memory limit' => $this->memoryLimit(),
            'Max execution' => $this->executionTime(),
            'Timezone' => $this->formatter->fallback($this->config->get('app.timezone')),
            'OpenSSL' => $this->formatter->fallback($this->opensslVersion()),
        ];
    }

    public function compactKeys(): array
    {
        return ['Operating system', 'Memory limit', 'Timezone'];
    }

    /**
     * PHP spells "no limit" as -1 in both settings; say so in words instead.
     */
    private function memoryLimit(): string
    {
        $limit = ini_get('memory_limit');

        return match ($limit) {
            false, '' => Formatter::NOT_AVAILABLE,
            '-1' => 'unlimited',
            default => $limit,
        };
    }

    private function executionTime(): string
    {
        $limit = (int) ini_get('max_execution_time');

        return $limit === 0 ? 'unlimited' : $limit.'s';
    }

    private function opensslVersion(): ?string
    {
        if (! defined('OPENSSL_VERSION_TEXT')) {
            return null;
        }

        // "OpenSSL 3.0.13 30 Jan 2024" — the trailing date adds nothing here.
        return preg_match('/^(\S+\s+\S+)/', OPENSSL_VERSION_TEXT, $matches) === 1
            ? $matches[1]
            : OPENSSL_VERSION_TEXT;
    }
}
