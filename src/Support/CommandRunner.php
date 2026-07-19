<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Support;

use Illuminate\Contracts\Foundation\Application;
use Symfony\Component\Process\Exception\ExceptionInterface;
use Symfony\Component\Process\Process;

/**
 * Runs short lived external commands from the project root.
 *
 * Anything that fails — missing binary, non zero exit, timeout — comes back as
 * null so callers can degrade to "Not available" without try/catch noise.
 */
class CommandRunner
{
    private const TIMEOUT = 2.0;

    public function __construct(private readonly Application $app) {}

    /**
     * @param  list<string>  $command
     */
    public function run(array $command): ?string
    {
        try {
            $process = new Process($command, $this->app->basePath(), timeout: self::TIMEOUT);
            $process->run();

            return $process->isSuccessful() ? trim($process->getOutput()) : null;
        } catch (ExceptionInterface) {
            return null;
        }
    }
}
