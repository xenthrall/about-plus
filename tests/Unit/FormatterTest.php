<?php

declare(strict_types=1);

use Tequia\AboutPlus\Support\Formatter;

beforeEach(function (): void {
    $this->formatter = new Formatter;
});

it('formats byte counts', function (int $bytes, string $expected): void {
    expect($this->formatter->bytes($bytes))->toBe($expected);
})->with([
    [0, '0 B'],
    [512, '512 B'],
    [1023, '1023 B'],
    [1024, '1 KB'],
    [12 * 1024, '12 KB'],
    [150 * 1024 * 1024, '150 MB'],
    [(int) (2.3 * 1024 ** 3), '2.3 GB'],
    [1024 ** 5, '1 PB'],
]);

it('formats durations', function (float $ms, string $expected): void {
    expect($this->formatter->duration($ms))->toBe($expected);
})->with([
    [0.4, '0 ms'],
    [120.0, '120 ms'],
    [999.0, '999 ms'],
    [1500.0, '1.5 s'],
    [2000.0, '2 s'],
]);

it('formats booleans', function (): void {
    expect($this->formatter->boolean(true))->toBe('true')
        ->and($this->formatter->boolean(false))->toBe('false');
});

it('falls back to "Not available" for empty values', function (string|int|null $value, string $expected): void {
    expect($this->formatter->fallback($value))->toBe($expected);
})->with([
    [null, Formatter::NOT_AVAILABLE],
    ['', Formatter::NOT_AVAILABLE],
    ['   ', Formatter::NOT_AVAILABLE],
    ['redis', 'redis'],
    [0, '0'],
]);

it('truncates long values', function (): void {
    expect($this->formatter->truncate('feat(hr): add employee export', 12))->toBe('feat(hr): a…')
        ->and($this->formatter->truncate('main', 12))->toBe('main');
});
