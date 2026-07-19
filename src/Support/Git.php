<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Support;

use Illuminate\Contracts\Foundation\Application;

/**
 * A thin, failure tolerant view of the project's git repository.
 *
 * Every method returns null when the project is not a repository, when git is
 * missing, or when the command fails for any other reason.
 */
class Git
{
    private ?bool $available = null;

    public function __construct(
        private readonly Application $app,
        private readonly CommandRunner $runner,
    ) {}

    public function isAvailable(): bool
    {
        return $this->available ??= is_dir($this->app->basePath('.git'))
            && $this->git(['rev-parse', '--is-inside-work-tree']) === 'true';
    }

    public function branch(): ?string
    {
        return $this->git(['rev-parse', '--abbrev-ref', 'HEAD']);
    }

    public function lastCommitMessage(): ?string
    {
        return $this->git(['log', '-1', '--pretty=%s']);
    }

    public function shortHash(): ?string
    {
        return $this->git(['log', '-1', '--pretty=%h']);
    }

    public function lastCommitAuthor(): ?string
    {
        return $this->git(['log', '-1', '--pretty=%an']);
    }

    public function lastCommitDate(): ?string
    {
        return $this->git(['log', '-1', '--pretty=%cd', '--date=short']);
    }

    /**
     * Number of files with uncommitted changes, or null when unavailable.
     */
    public function dirtyFiles(): ?int
    {
        $status = $this->git(['status', '--porcelain']);

        if ($status === null) {
            return null;
        }

        return $status === '' ? 0 : count(explode("\n", $status));
    }

    /**
     * @param  list<string>  $arguments
     */
    private function git(array $arguments): ?string
    {
        return $this->runner->run(['git', ...$arguments]);
    }
}
