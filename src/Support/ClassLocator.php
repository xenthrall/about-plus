<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Support;

use FilesystemIterator;
use Illuminate\Contracts\Foundation\Application;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use SplFileInfo;
use Throwable;

/**
 * Discovers the application's own classes through its PSR-4 autoload map.
 *
 * Counting by inheritance rather than by folder means a model living outside
 * `app/Models` is still counted, which is the whole point of the exercise.
 * Discovery happens once per process and is memoised.
 */
class ClassLocator
{
    /** @var list<ReflectionClass<object>>|null */
    private ?array $reflections = null;

    public function __construct(private readonly Application $app) {}

    /**
     * Count application classes matching the given predicate.
     *
     * @param  callable(ReflectionClass<object>): bool  $filter
     */
    public function countWhere(callable $filter): int
    {
        $count = 0;

        foreach ($this->reflections() as $reflection) {
            try {
                if ($filter($reflection)) {
                    $count++;
                }
            } catch (Throwable) {
                // A single unreadable class must not abort the whole count.
            }
        }

        return $count;
    }

    /**
     * Count concrete subclasses of the given parent class or interface.
     */
    public function countSubclassesOf(string $parent): int
    {
        return $this->countWhere(
            fn (ReflectionClass $class): bool => $class->isSubclassOf($parent)
        );
    }

    /**
     * Count classes whose namespace contains the given segment, e.g. "Listeners".
     */
    public function countInNamespace(string $segment): int
    {
        $needle = '\\'.trim($segment, '\\').'\\';

        return $this->countWhere(
            fn (ReflectionClass $class): bool => str_contains($class->getName(), $needle)
        );
    }

    /**
     * The reflected, instantiable classes owned by the application.
     *
     * @return list<ReflectionClass<object>>
     */
    private function reflections(): array
    {
        return $this->reflections ??= $this->discover();
    }

    /**
     * @return list<ReflectionClass<object>>
     */
    private function discover(): array
    {
        $reflections = [];

        foreach ($this->namespaceMap() as $namespace => $directory) {
            foreach ($this->phpFilesIn($directory) as $file) {
                $class = $this->classFor($file, $namespace, $directory);

                if ($class === null) {
                    continue;
                }

                try {
                    $reflection = new ReflectionClass($class);
                } catch (Throwable) {
                    continue;
                }

                // Abstract bases, contracts and enums are scaffolding, not the
                // artefacts a developer thinks of when counting "models".
                if ($reflection->isInstantiable() && ! $reflection->isEnum()) {
                    $reflections[] = $reflection;
                }
            }
        }

        return $reflections;
    }

    /**
     * The application's PSR-4 prefixes, limited to directories that exist.
     *
     * @return array<string, string>
     */
    private function namespaceMap(): array
    {
        $composer = $this->composerAutoload();
        $map = [];

        foreach ($composer as $namespace => $paths) {
            foreach ((array) $paths as $path) {
                $directory = $this->app->basePath(trim((string) $path, '/'));

                if (is_dir($directory)) {
                    $map[$namespace] = $directory;
                }
            }
        }

        return $map ?: $this->defaultNamespaceMap();
    }

    /**
     * @return array<string, string|list<string>>
     */
    private function composerAutoload(): array
    {
        $path = $this->app->basePath('composer.json');

        if (! is_file($path)) {
            return [];
        }

        try {
            $composer = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return [];
        }

        return is_array($composer['autoload']['psr-4'] ?? null)
            ? $composer['autoload']['psr-4']
            : [];
    }

    /**
     * @return array<string, string>
     */
    private function defaultNamespaceMap(): array
    {
        $appPath = $this->app->path();

        return is_dir($appPath) ? [$this->app->getNamespace() => $appPath] : [];
    }

    /**
     * @return iterable<SplFileInfo>
     */
    private function phpFilesIn(string $directory): iterable
    {
        try {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator(
                    $directory,
                    FilesystemIterator::SKIP_DOTS | FilesystemIterator::CURRENT_AS_FILEINFO,
                ),
                RecursiveIteratorIterator::SELF_FIRST,
                RecursiveIteratorIterator::CATCH_GET_CHILD,
            );
        } catch (Throwable) {
            return [];
        }

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                yield $file;
            }
        }
    }

    /**
     * Resolve a file to a loadable class name, or null when it holds none.
     */
    private function classFor(SplFileInfo $file, string $namespace, string $directory): ?string
    {
        $relative = substr($file->getRealPath() ?: $file->getPathname(), strlen($directory) + 1);

        $class = $namespace.str_replace(
            ['/', '.php'],
            ['\\', ''],
            $relative,
        );

        try {
            return class_exists($class) ? $class : null;
        } catch (Throwable) {
            // Loading the file threw — treat it as if it held nothing.
            return null;
        }
    }
}
