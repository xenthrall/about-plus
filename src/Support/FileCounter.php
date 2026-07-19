<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Support;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Throwable;

/**
 * Counts files on disk, used where a class based count is not meaningful
 * (migrations and seeders being the obvious cases).
 */
class FileCounter
{
    /**
     * Count files below a directory, optionally filtering by extension.
     *
     * @param  list<string>  $directories  searched in order; all are counted
     */
    public function count(array $directories, string $extension = 'php', bool $recursive = true): int
    {
        $total = 0;

        foreach ($directories as $directory) {
            $total += $this->countIn($directory, $extension, $recursive);
        }

        return $total;
    }

    private function countIn(string $directory, string $extension, bool $recursive): int
    {
        if (! is_dir($directory)) {
            return 0;
        }

        try {
            $files = new RecursiveDirectoryIterator(
                $directory,
                FilesystemIterator::SKIP_DOTS | FilesystemIterator::CURRENT_AS_FILEINFO,
            );

            $iterator = $recursive
                ? new RecursiveIteratorIterator($files, RecursiveIteratorIterator::SELF_FIRST, RecursiveIteratorIterator::CATCH_GET_CHILD)
                : $files;

            $count = 0;

            /** @var SplFileInfo $file */
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === $extension) {
                    $count++;
                }
            }

            return $count;
        } catch (Throwable) {
            return 0;
        }
    }
}
