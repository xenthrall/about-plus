<?php

declare(strict_types=1);

namespace Tequia\AboutPlus;

use Tequia\AboutPlus\Contracts\AboutSection;
use Tequia\AboutPlus\Contracts\HasCompactView;

/**
 * The gathered dashboard: a set of rendered sections, in display order.
 *
 * Sections are rendered once on construction, so the console and JSON views can
 * never disagree about what the project looks like.
 */
class Dashboard
{
    /** @var array<string, array{label: string, entries: array<string, string|int|bool|null>}> */
    private readonly array $sections;

    /**
     * @param  list<AboutSection>  $sections
     */
    public function __construct(array $sections, private readonly bool $compact = false)
    {
        $this->sections = $this->gather($sections);
    }

    public function isEmpty(): bool
    {
        return $this->sections === [];
    }

    /**
     * The dashboard as it is written to the terminal, with values stringified.
     *
     * @return array<string, array{label: string, entries: array<string, string>}>
     */
    public function forDisplay(): array
    {
        return array_map(
            static fn (array $section): array => [
                'label' => $section['label'],
                'entries' => array_map(self::stringify(...), $section['entries']),
            ],
            $this->sections,
        );
    }

    /**
     * The dashboard as a JSON friendly structure, keeping native value types.
     *
     * @return array<string, array<string, string|int|bool|null>>
     */
    public function forJson(): array
    {
        $payload = [];

        foreach ($this->sections as $key => $section) {
            $entries = [];

            foreach ($section['entries'] as $label => $value) {
                $entries[self::slug($label)] = $value;
            }

            $payload[$key] = $entries;
        }

        return $payload;
    }

    /**
     * @param  list<AboutSection>  $sections
     * @return array<string, array{label: string, entries: array<string, string|int|bool|null>}>
     */
    private function gather(array $sections): array
    {
        $gathered = [];

        foreach ($sections as $section) {
            $gathered[$section->key()] = [
                'label' => $section->label(),
                'entries' => $this->entriesFor($section),
            ];
        }

        return $gathered;
    }

    /**
     * @return array<string, string|int|bool|null>
     */
    private function entriesFor(AboutSection $section): array
    {
        $entries = $section->render();

        if (! $this->compact || ! $section instanceof HasCompactView) {
            return $entries;
        }

        // Intersecting keeps render()'s ordering, so a section cannot reshuffle
        // itself by listing its compact keys out of order.
        $compacted = array_intersect_key($entries, array_flip($section->compactKeys()));

        // A section that fell back to a different shape — git outside a
        // repository, say — keeps its full view rather than vanishing.
        return $compacted === [] ? $entries : $compacted;
    }

    private static function stringify(string|int|bool|null $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            $value === null => '',
            default => (string) $value,
        };
    }

    /**
     * "Debug mode" => "debug_mode", "storage/app" => "storage_app".
     */
    private static function slug(string $label): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($label)) ?? $label, '_');
    }
}
