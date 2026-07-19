<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Support;

use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Tequia\AboutPlus\Contracts\AboutSection;

/**
 * Resolves the configured sections and narrows them down to what was asked for.
 *
 * Adding a section to the dashboard is a one line change in the package config,
 * which is what keeps `AboutPlusCommand` free of any knowledge about them.
 */
class SectionRegistry
{
    /**
     * @param  list<class-string<AboutSection>>  $sections
     */
    public function __construct(
        private readonly Container $container,
        private readonly array $sections,
    ) {}

    /**
     * All configured sections, in display order.
     *
     * @return list<AboutSection>
     */
    public function all(): array
    {
        return array_map($this->resolve(...), $this->sections);
    }

    /**
     * The sections left after applying the `--only` and `--except` filters.
     *
     * @param  list<string>  $only  keys to keep; empty means "keep everything"
     * @param  list<string>  $except  keys to drop
     * @return list<AboutSection>
     */
    public function filtered(array $only = [], array $except = []): array
    {
        $only = $this->normalise($only);
        $except = $this->normalise($except);

        $sections = array_filter($this->all(), function (AboutSection $section) use ($only, $except): bool {
            $key = strtolower($section->key());

            return ($only === [] || in_array($key, $only, true))
                && ! in_array($key, $except, true);
        });

        return array_values($sections);
    }

    /**
     * Every available section key, for validation and error messages.
     *
     * @return list<string>
     */
    public function keys(): array
    {
        return array_map(static fn (AboutSection $section): string => $section->key(), $this->all());
    }

    /**
     * @param  class-string<AboutSection>  $section
     */
    private function resolve(string $section): AboutSection
    {
        $instance = $this->container->make($section);

        if (! $instance instanceof AboutSection) {
            throw new InvalidArgumentException(
                sprintf('[%s] must implement [%s].', $section, AboutSection::class)
            );
        }

        return $instance;
    }

    /**
     * Accepts both `--only=git,cache` and repeated `--only` flags.
     *
     * @param  list<string>  $values
     * @return list<string>
     */
    private function normalise(array $values): array
    {
        $keys = [];

        foreach ($values as $value) {
            foreach (explode(',', $value) as $key) {
                $key = strtolower(trim($key));

                if ($key !== '') {
                    $keys[] = $key;
                }
            }
        }

        return array_values(array_unique($keys));
    }
}
