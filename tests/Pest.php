<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Output\BufferedOutput;
use Tequia\AboutPlus\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

/**
 * Run `about:plus` and capture everything it wrote.
 *
 * @param  array<string, mixed>  $parameters
 */
function renderCommand(array $parameters = []): string
{
    $output = new BufferedOutput;

    Artisan::call('about:plus', $parameters, $output);

    return $output->fetch();
}

/**
 * Run `about:plus --json` and decode the payload.
 *
 * @param  array<string, mixed>  $parameters
 * @return array<string, mixed>
 */
function renderJson(array $parameters = []): array
{
    return json_decode(
        renderCommand($parameters + ['--json' => true]),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );
}
