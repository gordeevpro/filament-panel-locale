<?php

namespace GordeevPro\StarterKit\Locales;

use Illuminate\Support\ServiceProvider;

class LocaleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(dirname(__DIR__, 2).'/resources/views', 'gsk-locale');
        $this->loadTranslationsFrom(dirname(__DIR__, 2).'/resources/lang', 'gsk-locale');
    }
}
