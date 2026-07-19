<?php

declare(strict_types=1);

use Tequia\AboutPlus\Sections\GitSection;
use Tequia\AboutPlus\Support\Formatter;
use Tequia\AboutPlus\Support\Git;

it('reports "Not available" outside a repository', function (): void {
    $git = Mockery::mock(Git::class);
    $git->shouldReceive('isAvailable')->andReturnFalse();
    $git->shouldNotReceive('branch');

    $section = new GitSection($git, new Formatter);

    expect($section->render())->toBe(['Repository' => Formatter::NOT_AVAILABLE]);
});

it('renders repository details when git is available', function (): void {
    $git = Mockery::mock(Git::class);
    $git->shouldReceive('isAvailable')->andReturnTrue();
    $git->shouldReceive('branch')->andReturn('main');
    $git->shouldReceive('lastCommitMessage')->andReturn('feat(hr): add employee export');
    $git->shouldReceive('shortHash')->andReturn('a12f4bc');
    $git->shouldReceive('lastCommitAuthor')->andReturn('Tequia');
    $git->shouldReceive('lastCommitDate')->andReturn('2026-07-18');
    $git->shouldReceive('dirtyFiles')->andReturn(3);

    expect((new GitSection($git, new Formatter))->render())->toBe([
        'Branch' => 'main',
        'Last commit' => 'feat(hr): add employee export',
        'Commit hash' => 'a12f4bc',
        'Author' => 'Tequia',
        'Committed on' => '2026-07-18',
        'Uncommitted files' => '3',
    ]);
});

it('degrades gracefully when individual git commands fail', function (): void {
    $git = Mockery::mock(Git::class);
    $git->shouldReceive('isAvailable')->andReturnTrue();
    $git->shouldReceive('branch')->andReturn('main');
    $git->shouldReceive('lastCommitMessage', 'shortHash', 'lastCommitAuthor', 'lastCommitDate')->andReturnNull();
    $git->shouldReceive('dirtyFiles')->andReturnNull();

    expect((new GitSection($git, new Formatter))->render())
        ->toMatchArray([
            'Branch' => 'main',
            'Last commit' => Formatter::NOT_AVAILABLE,
            'Commit hash' => Formatter::NOT_AVAILABLE,
        ]);
});

it('renders a project without a repository end to end', function (): void {
    // Testbench's skeleton application is not a git repository, so this
    // exercises the degraded path all the way through the command.
    expect(renderJson(['--only' => ['git']])['git'])
        ->toBe(['repository' => Formatter::NOT_AVAILABLE]);
});
