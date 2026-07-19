<?php

declare(strict_types=1);

it('outputs valid json', function (): void {
    $payload = renderJson();

    expect($payload)->toBeArray()
        ->and($payload)->toHaveKeys([
            'application', 'framework', 'project', 'database',
            'cache', 'queue', 'storage', 'git', 'system', 'meta',
        ]);
});

it('slugs entry labels', function (): void {
    expect(renderJson()['application'])
        ->toHaveKeys(['name', 'environment', 'debug_mode', 'url']);
});

it('keeps native value types', function (): void {
    $payload = renderJson();

    expect($payload['project']['routes'])->toBeInt()
        ->and($payload['application']['name'])->toBe('About Plus Test');
});

it('includes execution metadata', function (): void {
    expect(renderJson()['meta'])
        ->toHaveKeys(['duration_ms', 'memory_bytes']);
});

it('honours the section filters', function (): void {
    $payload = renderJson(['--only' => ['cache']]);

    expect($payload)->toHaveKey('cache')
        ->and($payload)->not->toHaveKey('system');
});

it('emits no ansi escape codes', function (): void {
    expect(renderCommand(['--json' => true]))->not->toContain("\033");
});
