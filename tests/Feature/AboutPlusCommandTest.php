<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;

it('registers the about:plus command', function (): void {
    expect(Artisan::all())->toHaveKey('about:plus');
});

it('renders every configured section', function (): void {
    $this->artisan('about:plus')
        ->assertSuccessful()
        ->expectsOutputToContain('Application')
        ->expectsOutputToContain('Framework')
        ->expectsOutputToContain('Project')
        ->expectsOutputToContain('Database')
        ->expectsOutputToContain('Cache')
        ->expectsOutputToContain('Queue')
        ->expectsOutputToContain('Storage')
        ->expectsOutputToContain('Git')
        ->expectsOutputToContain('System');
});

it('shows the application name in the banner', function (): void {
    $this->artisan('about:plus')
        ->assertSuccessful()
        ->expectsOutputToContain('About Plus Test');
});

it('reports how long the dashboard took to build', function (): void {
    $this->artisan('about:plus')
        ->assertSuccessful()
        ->expectsOutputToContain('Rendered in');
});

it('renders a single section with --only', function (): void {
    $output = renderCommand(['--only' => ['git']]);

    expect($output)->toContain('Git')
        ->and($output)->not->toContain('Operating system');
});

it('accepts a comma separated list in --only', function (): void {
    $output = renderCommand(['--only' => ['git,cache']]);

    expect($output)->toContain('Git')
        ->and($output)->toContain('Cache')
        ->and($output)->not->toContain('Operating system');
});

it('hides a section with --except', function (): void {
    $output = renderCommand(['--except' => ['storage']]);

    expect($output)->toContain('Application')
        ->and($output)->not->toContain('storage/logs');
});

it('is case insensitive when filtering sections', function (): void {
    $output = renderCommand(['--only' => ['GIT']]);

    expect($output)->toContain('Git')
        ->and($output)->not->toContain('Operating system');
});

it('fails when no section matches the filters', function (): void {
    $this->artisan('about:plus', ['--only' => ['does-not-exist']])
        ->assertFailed()
        ->expectsOutputToContain('No sections matched');
});

it('shortens the dashboard with --compact', function (): void {
    $full = renderCommand();
    $compact = renderCommand(['--compact' => true]);

    expect($compact)->toContain('Name')
        ->and($compact)->not->toContain('Maintenance')
        ->and(mb_strlen($compact))->toBeLessThan(mb_strlen($full));
});

it('leaves sections without a compact view untouched', function (): void {
    expect(renderCommand(['--compact' => true, '--only' => ['cache']]))
        ->toContain('Prefix');
});
