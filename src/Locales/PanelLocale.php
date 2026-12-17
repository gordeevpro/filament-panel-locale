<?php

namespace GordeevPro\StarterKit\Locales;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class PanelLocale
{
    public const SESSION_KEY = 'starter_kit_panel_locale';

    public static function resolve(Request $request): string
    {
        if (! Locales::multilingual()) {
            return Locales::default();
        }

        foreach ([$request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null, $request->cookie(self::cookieName())] as $candidate) {
            if (Locales::isSupported($candidate)) {
                return $candidate;
            }
        }

        return Locales::default();
    }

    public static function remember(Request $request, string $locale): void
    {
        if ($request->hasSession()) {
            $request->session()->put(self::SESSION_KEY, $locale);
        }

        Cookie::queue(self::cookieName(), $locale, 60 * 24 * 365);
    }

    public static function cookieName(): string
    {
        return (string) config('filament-gsk-core.panel_locale_cookie', 'starter_kit_panel_locale');
    }
}
