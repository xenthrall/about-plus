<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Contracts;

/**
 * Implemented by sections that can present a shortened view under `--compact`.
 *
 * Sections that do not implement this contract are rendered in full, so opting
 * in stays entirely optional.
 */
interface HasCompactView extends AboutSection
{
    /**
     * The entry labels to keep when rendering compactly, in display order.
     *
     * @return list<string>
     */
    public function compactKeys(): array;
}
