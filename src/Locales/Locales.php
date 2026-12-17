<?php

namespace GordeevPro\StarterKit\Locales;

class Locales
{
    public static function all(): array
    {
        $locales = array_filter(
            (array) config('filament-gsk-core.locales', []),
            fn (mixed $label, int|string $code): bool => static::isValidCode($code) && is_string($label) && $label !== '',
            ARRAY_FILTER_USE_BOTH,
        );

        if ($locales !== []) {
            return $locales;
        }

        $fallback = static::fallback();

        return [$fallback => $fallback];
    }

    public static function codes(): array
    {
        return array_keys(static::all());
    }

    public static function default(): string
    {
        $default = config('filament-gsk-core.default_locale');

        return static::isSupported($default) ? $default : array_key_first(static::all());
    }

    public static function defaultFirst(): array
    {
        $default = static::default();

        return [$default, ...array_values(array_diff(static::codes(), [$default]))];
    }

    public static function isSupported(mixed $code): bool
    {
        return is_string($code) && array_key_exists($code, static::all());
    }

    public static function label(string $code): string
    {
        return static::all()[$code] ?? $code;
    }

    public static function short(string $code): string
    {
        return strtoupper(substr($code, 0, 2));
    }

    public static function htmlLang(string $code): string
    {
        return str_replace('_', '-', $code);
    }

    public static function multilingual(): bool
    {
        return (bool) config('filament-gsk-core.multilingual', false) && count(static::all()) > 1;
    }

    protected static function isValidCode(mixed $code): bool
    {
        return is_string($code) && preg_match('/^[a-z]{2}(?:_[A-Z]{2})?$/', $code) === 1;
    }

    protected static function fallback(): string
    {
        $locale = config('app.locale');

        return static::isValidCode($locale) ? $locale : 'en';
    }
}
