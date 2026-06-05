<?php

use App\Providers\AppServiceProvider;
use Illuminate\Events\EventServiceProvider;
use Illuminate\Filesystem\FilesystemServiceProvider;
use Illuminate\Translation\TranslationServiceProvider;
use Illuminate\View\ViewServiceProvider;

return [
    AppServiceProvider::class,
    EventServiceProvider::class,
    FilesystemServiceProvider::class,
    TranslationServiceProvider::class,
    ViewServiceProvider::class,
];
