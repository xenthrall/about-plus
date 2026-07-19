<?php

declare(strict_types=1);

namespace Tequia\AboutPlus;

use Illuminate\Contracts\Config\Repository;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Tequia\AboutPlus\Commands\AboutPlusCommand;
use Tequia\AboutPlus\Support\ClassLocator;
use Tequia\AboutPlus\Support\SectionRegistry;

class AboutPlusServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('about-plus')
            ->hasConfigFile()
            ->hasCommand(AboutPlusCommand::class);
    }

    public function packageRegistered(): void
    {
        // Class discovery walks the whole application, so it is worth doing at
        // most once per process.
        $this->app->singleton(ClassLocator::class);

        $this->app->singleton(SectionRegistry::class, function ($app): SectionRegistry {
            /** @var list<class-string<Contracts\AboutSection>> $sections */
            $sections = $app->make(Repository::class)->get('about-plus.sections', []);

            return new SectionRegistry($app, $sections);
        });
    }
}
