![Panel Locale для Filament от Gordeev.Pro](docs/cover.jpg)

# Panel Locale для Filament

Переключатель языка интерфейса панели Filament, независимый от языка редактируемых записей. Выбранная локаль сохраняется в сессии и cookie отдельно для каждого пользователя.

**Filament 5** · Laravel 13 · PHP 8.4+ · Apache-2.0 · [English documentation](README.md)

| Светлая тема | Тёмная тема |
| --- | --- |
| [![Меню выбора языка в светлой теме](docs/preview.png)](docs/preview.png) | [![Меню выбора языка в тёмной теме](docs/dark.png)](docs/dark.png) |

## Установка

Установите пакет через Composer:

```sh
composer require gordeevpro/filament-panel-locale
```

Провайдер `LocaleServiceProvider` регистрируется в Laravel автоматически.

## Настройка

Создайте файл `config/filament-gsk-core.php` (или добавьте указанные ключи в уже существующий конфиг), чтобы задать список доступных языков интерфейса:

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

## Подключение плагина

Зарегистрируйте `PanelLocalePlugin` в провайдере вашей панели Filament:

```php
use GordeevPro\StarterKit\Filament\PanelLocalePlugin;

return $panel
    ->plugin(new PanelLocalePlugin());
```

## Проверка работы

Переключите язык интерфейса через меню в верхней панели и обновите страницу — выбранная локаль сохранится. Откройте панель в другой сессии (или режиме инкогнито), чтобы убедиться, что выбор языка действует индивидуально для каждого пользователя и не влияет на язык контента.

## Совместимость

Пакет проверен автономно на Filament 5.11.4, Laravel 13 и PHP 8.4+. Он не требует установки Gordeev Starter Kit целиком и сохраняет пространство имён `GordeevPro\StarterKit` для совместимости с существующими проектами.

## Поддержка проекта

Пакет распространяется бесплатно под лицензией Apache 2.0. Если он экономит время вашей команде в продакшене, поддержать выпуск обновлений совместимости и развитие документации можно на Boosty:

[![Поддержать на Boosty](https://img.shields.io/badge/%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C_%D0%BD%D0%B0-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Лицензия Apache-2.0](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
