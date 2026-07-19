<?php

declare(strict_types=1);

use Composer\Autoload\ClassLoader;
use Illuminate\Console\Command;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use ReflectionClass;
use Tequia\AboutPlus\Support\ClassLocator;

/**
 * Point a locator at the fixture project, which stands in for a real
 * application: its own composer.json, its own PSR-4 prefixes.
 */
function fixtureLocator(?string $basePath = null): ClassLocator
{
    $basePath ??= dirname(__DIR__).'/Fixtures/project';

    $app = Mockery::mock(Application::class);
    $app->shouldReceive('basePath')
        ->andReturnUsing(static fn (string $path = ''): string => rtrim($basePath.'/'.$path, '/'));
    $app->shouldReceive('path')->andReturn($basePath.'/app');
    $app->shouldReceive('getNamespace')->andReturn('Fixture\\Project\\');

    return new ClassLocator($app);
}

beforeEach(function (): void {
    // The fixture is not part of the package autoload map, so register it the
    // way the application's own autoloader would.
    /** @var ClassLoader $loader */
    $loader = require dirname(__DIR__, 2).'/vendor/autoload.php';
    $loader->addPsr4('Fixture\\Project\\', dirname(__DIR__).'/Fixtures/project/app');
});

it('counts subclasses wherever they live', function (): void {
    // Invoice, Nested\LineItem and Support\Ledger — the last one outside app/Models.
    expect(fixtureLocator()->countSubclassesOf(Model::class))->toBe(3);
});

it('ignores abstract classes', function (): void {
    expect(fixtureLocator()->countWhere(
        static fn (ReflectionClass $class): bool => $class->getShortName() === 'AbstractReport'
    ))->toBe(0);
});

it('ignores enums', function (): void {
    expect(fixtureLocator()->countWhere(
        static fn (ReflectionClass $class): bool => $class->getShortName() === 'Status'
    ))->toBe(0);
});

it('counts by namespace segment', function (): void {
    $locator = fixtureLocator();

    expect($locator->countInNamespace('Http\\Controllers'))->toBe(1)
        ->and($locator->countInNamespace('Listeners'))->toBe(1)
        ->and($locator->countInNamespace('Policies'))->toBe(0);
});

it('finds artisan commands', function (): void {
    expect(fixtureLocator()->countSubclassesOf(Command::class))->toBe(1);
});

it('skips autoload prefixes whose directory is missing', function (): void {
    // The fixture declares Fixture\Missing\ => does-not-exist/; reaching this
    // point at all means the missing directory was skipped rather than fatal.
    expect(fixtureLocator()->countWhere(static fn (): bool => true))->toBeGreaterThan(0);
});

it('returns nothing for a project it cannot read', function (): void {
    expect(fixtureLocator('/tmp/about-plus-does-not-exist')->countWhere(static fn (): bool => true))
        ->toBe(0);
});
