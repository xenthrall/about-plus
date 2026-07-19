<?php

declare(strict_types=1);

use Tequia\AboutPlus\Sections;

it('ships a config file', function (): void {
    expect(config('about-plus.sections'))->toBeArray()->not->toBeEmpty()
        ->and(config('about-plus.title'))->toBe('ABOUT PLUS');
});

it('publishes the config under a predictable tag', function (): void {
    $this->artisan('vendor:publish', ['--tag' => 'about-plus-config'])->assertSuccessful();

    expect(config_path('about-plus.php'))->toBeFile();
})->after(fn () => @unlink(config_path('about-plus.php')));

it('renders the sections listed in the config, in order', function (): void {
    config()->set('about-plus.sections', [
        Sections\SystemSection::class,
        Sections\CacheSection::class,
    ]);

    expect(array_keys(renderJson()))->toBe(['system', 'cache', 'meta']);
});

it('uses the configured banner title', function (): void {
    config()->set('about-plus.title', 'TEQUIA STACK');

    expect(renderCommand())->toContain('TEQUIA STACK');
});
