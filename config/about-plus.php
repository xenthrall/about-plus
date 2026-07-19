<?php

declare(strict_types=1);

use Tequia\AboutPlus\Sections;

return [

    /*
    |--------------------------------------------------------------------------
    | Dashboard Title
    |--------------------------------------------------------------------------
    |
    | Shown inside the banner at the top of the dashboard, next to your
    | application name.
    |
    */

    'title' => 'ABOUT PLUS',

    /*
    |--------------------------------------------------------------------------
    | Sections
    |--------------------------------------------------------------------------
    |
    | The sections rendered by `php artisan about:plus`, in display order.
    | Remove one to hide it for good, or append your own class implementing
    | Tequia\AboutPlus\Contracts\AboutSection to extend the dashboard.
    |
    */

    'sections' => [
        Sections\ApplicationSection::class,
        Sections\FrameworkSection::class,
        Sections\ProjectSection::class,
        Sections\DatabaseSection::class,
        Sections\CacheSection::class,
        Sections\QueueSection::class,
        Sections\StorageSection::class,
        Sections\GitSection::class,
        Sections\SystemSection::class,
    ],

];
