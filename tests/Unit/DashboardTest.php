<?php

declare(strict_types=1);

use Tequia\AboutPlus\Contracts\AboutSection;
use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Dashboard;

function plainSection(): AboutSection
{
    return new class implements AboutSection
    {
        public function key(): string
        {
            return 'plain';
        }

        public function label(): string
        {
            return 'Plain';
        }

        public function render(): array
        {
            return ['Debug mode' => true, 'Routes' => 42, 'Nothing' => null];
        }
    };
}

function compactSection(): HasCompactView
{
    return new class implements HasCompactView
    {
        public function key(): string
        {
            return 'compact';
        }

        public function label(): string
        {
            return 'Compact';
        }

        public function render(): array
        {
            return ['First' => 'a', 'Second' => 'b', 'Third' => 'c'];
        }

        public function compactKeys(): array
        {
            return ['Third', 'First'];
        }
    };
}

it('is empty without sections', function (): void {
    expect((new Dashboard([]))->isEmpty())->toBeTrue();
});

it('stringifies values for the console', function (): void {
    expect((new Dashboard([plainSection()]))->forDisplay())->toBe([
        'plain' => [
            'label' => 'Plain',
            'entries' => ['Debug mode' => 'true', 'Routes' => '42', 'Nothing' => ''],
        ],
    ]);
});

it('keeps native types and slugs labels for json', function (): void {
    expect((new Dashboard([plainSection()]))->forJson())->toBe([
        'plain' => ['debug_mode' => true, 'routes' => 42, 'nothing' => null],
    ]);
});

it('narrows sections that support a compact view', function (): void {
    expect((new Dashboard([compactSection()], compact: true))->forJson())
        ->toBe(['compact' => ['first' => 'a', 'third' => 'c']]);
});

it('leaves sections without a compact view intact', function (): void {
    expect((new Dashboard([plainSection()], compact: true))->forJson()['plain'])
        ->toHaveCount(3);
});

it('keeps the full view when no compact key matches', function (): void {
    $section = new class implements HasCompactView
    {
        public function key(): string
        {
            return 'fallback';
        }

        public function label(): string
        {
            return 'Fallback';
        }

        public function render(): array
        {
            return ['Repository' => 'Not available'];
        }

        public function compactKeys(): array
        {
            return ['Branch', 'Commit hash'];
        }
    };

    expect((new Dashboard([$section], compact: true))->forJson())
        ->toBe(['fallback' => ['repository' => 'Not available']]);
});
