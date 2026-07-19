<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Support;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Throwable;

/**
 * Recursively measures directories on disk.
 */
class DirectorySize
{
    /**
     * Total size in bytes of every file below the given path.
     *
     * Returns null when the directory does not exist or cannot be traversed,
     * which lets sections report "Not available" instead of a misleading zero.
     */
    public function of(string $directory): ?int
    {
        if (! is_dir($directory)) {
            return null;
        }

        try {
            $bytes = 0;

            /** @var SplFileInfo $file */
            foreach ($this->iterator($directory) as $file) {
                if ($file->isFile()) {
                    $bytes += $file->getSize();
                }
            }

            return $bytes;
        } catch (Throwable) {
            return null;
        }
    }

    private function iterator(string $directory): RecursiveIteratorIterator
    {
        return new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                $directory,
                FilesystemIterator::SKIP_DOTS | FilesystemIterator::CURRENT_AS_FILEINFO,
            ),
            RecursiveIteratorIterator::SELF_FIRST,
            RecursiveIteratorIterator::CATCH_GET_CHILD,
        );
    }
}
