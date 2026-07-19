<?php

declare(strict_types=1);

use Tequia\AboutPlus\Sections\CacheSection;
use Tequia\AboutPlus\Sections\GitSection;
use Tequia\AboutPlus\Support\SectionRegistry;

function registry(): SectionRegistry
{
    return app(SectionRegistry::class);
}

it('resolves every configured section', function (): void {
    expect(registry()->keys())->toBe([
        'application', 'framework', 'project', 'database',
        'cache', 'queue', 'storage', 'git', 'system',
    ]);
});

it('keeps only the requested sections', function (): void {
    expect(registry()->filtered(only: ['git']))
        ->toHaveCount(1)
        ->and(registry()->filtered(only: ['git'])[0])->toBeInstanceOf(GitSection::class);
});

it('splits comma separated filters', function (): void {
    expect(registry()->filtered(only: ['git, cache']))->toHaveCount(2);
});

it('drops excluded sections', function (): void {
    $keys = array_map(
        static fn ($section): string => $section->key(),
        registry()->filtered(except: ['storage', 'system']),
    );

    expect($keys)->not->toContain('storage')
        ->and($keys)->not->toContain('system')
        ->and($keys)->toContain('cache');
});

it('lets --except win over --only', function (): void {
    expect(registry()->filtered(only: ['git'], except: ['git']))->toBeEmpty();
});

it('returns nothing for unknown keys', function (): void {
    expect(registry()->filtered(only: ['nope']))->toBeEmpty();
});

it('honours the section list it was given', function (): void {
    expect((new SectionRegistry(app(), [CacheSection::class]))->keys())->toBe(['cache']);
});

it('rejects classes that are not sections', function (): void {
    $registry = new SectionRegistry(app(), [stdClass::class]);

    expect(fn () => $registry->all())
        ->toThrow(InvalidArgumentException::class, 'must implement');
});
