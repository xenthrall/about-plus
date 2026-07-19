<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Support\Formatter;
use Tequia\AboutPlus\Support\Git;

class GitSection implements HasCompactView
{
    public function __construct(
        private readonly Git $git,
        private readonly Formatter $formatter,
    ) {}

    public function key(): string
    {
        return 'git';
    }

    public function label(): string
    {
        return 'Git';
    }

    public function render(): array
    {
        if (! $this->git->isAvailable()) {
            return ['Repository' => Formatter::NOT_AVAILABLE];
        }

        return [
            'Branch' => $this->formatter->fallback($this->git->branch()),
            'Last commit' => $this->formatter->fallback($this->git->lastCommitMessage()),
            'Commit hash' => $this->formatter->fallback($this->git->shortHash()),
            'Author' => $this->formatter->fallback($this->git->lastCommitAuthor()),
            'Committed on' => $this->formatter->fallback($this->git->lastCommitDate()),
            'Uncommitted files' => $this->formatter->fallback($this->git->dirtyFiles()),
        ];
    }

    public function compactKeys(): array
    {
        return ['Branch', 'Last commit', 'Commit hash'];
    }
}
