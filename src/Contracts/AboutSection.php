<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Contracts;

/**
 * A single block of the `about:plus` dashboard.
 *
 * Sections are resolved from the container, so any dependency they need may be
 * type hinted in their constructor. They return plain scalars only — colouring
 * and alignment belong to the renderer, which keeps `--json` output clean.
 */
interface AboutSection
{
    /**
     * Machine readable identifier, used by `--only`, `--except` and JSON keys.
     */
    public function key(): string;

    /**
     * Human readable heading shown above the block.
     */
    public function label(): string;

    /**
     * The section's entries, as an ordered label => value map.
     *
     * @return array<string, string|int|bool|null>
     */
    public function render(): array;
}
