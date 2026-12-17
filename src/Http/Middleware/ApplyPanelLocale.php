<?php

namespace GordeevPro\StarterKit\Http\Middleware;

use Closure;
use GordeevPro\StarterKit\Locales\PanelLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\Response;

class ApplyPanelLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = PanelLocale::resolve($request);

        app()->setLocale($locale);
        Number::useLocale($locale);

        return $next($request);
    }
}
