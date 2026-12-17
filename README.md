![Panel Locale for Filament by Gordeev.Pro](docs/cover.jpg)

# Panel Locale for Filament

Switch the Filament panel interface language per user without affecting the language of the content being edited. The chosen locale is stored in the session and a cookie.

**Filament 5** · Laravel 13 · PHP 8.4+ · Apache-2.0 · [Русская инструкция](README.ru.md)

| Light mode | Dark mode |
| --- | --- |
| [![Interface language menu in light mode](docs/preview.png)](docs/preview.png) | [![Interface language menu in dark mode](docs/dark.png)](docs/dark.png) |

## Installation

Install the package via Composer:

```sh
composer require gordeevpro/filament-panel-locale
```

Laravel discovers `LocaleServiceProvider` automatically.

## Configuration

Create `config/filament-gsk-core.php` (or merge these keys into your existing file) to define the available panel languages:

```php
<?php

return [
    'locales' => [
        'en' => 'English',
        'ru' => 'Русский',
    ],
    'default_locale' => 'en',
    'multilingual' => true,
];
```

## Register the Plugin

Attach `PanelLocalePlugin` in your Filament panel provider while keeping the rest of your panel configuration intact:

```php
use GordeevPro\StarterKit\Filament\PanelLocalePlugin;

return $panel
    ->plugin(new PanelLocalePlugin());
```

## Verification

Open the panel, switch the interface language using the topbar menu, and reload the page. Open a second browser session to confirm that the chosen interface locale stays isolated to each user.

## Compatibility

Tested standalone with Filament 5.11.4, Laravel 13, and PHP 8.4+. The package does not require the full Gordeev Starter Kit application and keeps the `GordeevPro\StarterKit` namespace for backward compatibility.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on Boosty:

[![Support on Boosty](https://img.shields.io/badge/Support_on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
