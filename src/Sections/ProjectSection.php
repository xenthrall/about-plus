<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Sections;

use Illuminate\Console\Command;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Illuminate\Routing\Router;
use ReflectionClass;
use Tequia\AboutPlus\Contracts\HasCompactView;
use Tequia\AboutPlus\Support\ClassLocator;

/**
 * Counts the building blocks of the application.
 *
 * Counts are inheritance based where a base class exists, and namespace based
 * where one does not — a listener or an observer has nothing to extend.
 */
class ProjectSection implements HasCompactView
{
    public function __construct(
        private readonly ClassLocator $classes,
        private readonly Router $router,
    ) {}

    public function key(): string
    {
        return 'project';
    }

    public function label(): string
    {
        return 'Project';
    }

    public function render(): array
    {
        return [
            'Routes' => $this->router->getRoutes()->count(),
            'Middleware' => $this->middlewareCount(),
            'Models' => $this->classes->countSubclassesOf(Model::class),
            'Controllers' => $this->classes->countInNamespace('Http\\Controllers'),
            'Policies' => $this->classes->countInNamespace('Policies'),
            'Events' => $this->classes->countInNamespace('Events'),
            'Listeners' => $this->classes->countInNamespace('Listeners'),
            'Observers' => $this->classes->countInNamespace('Observers'),
            'Jobs' => $this->jobCount(),
            'Notifications' => $this->classes->countSubclassesOf(Notification::class),
            'Mailables' => $this->classes->countSubclassesOf(Mailable::class),
            'Commands' => $this->classes->countSubclassesOf(Command::class),
        ];
    }

    public function compactKeys(): array
    {
        return ['Routes', 'Models', 'Controllers', 'Commands'];
    }

    /**
     * Queueable classes plus anything parked in a Jobs namespace, counted once.
     */
    private function jobCount(): int
    {
        return $this->classes->countWhere(
            static fn (ReflectionClass $class): bool => $class->implementsInterface(ShouldQueue::class)
                || str_contains($class->getName(), '\\Jobs\\')
        );
    }

    /**
     * Route middleware aliases plus every entry across the middleware groups.
     */
    private function middlewareCount(): int
    {
        $groups = array_merge(...array_values($this->router->getMiddlewareGroups()) ?: [[]]);

        return count(array_unique(array_merge(
            array_values($this->router->getMiddleware()),
            $groups,
        )));
    }
}
