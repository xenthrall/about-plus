<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Tequia\AboutPlus\AboutPlusServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [AboutPlusServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.name', 'About Plus Test');
        $app['config']->set('app.env', 'testing');
        $app['config']->set('app.debug', true);
        $app['config']->set('app.url', 'http://localhost');
    }
}
