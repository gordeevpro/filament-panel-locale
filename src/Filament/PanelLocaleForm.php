<?php

namespace GordeevPro\StarterKit\Filament;

use Filament\Auth\Pages\Login;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\View;
use GordeevPro\StarterKit\Locales\Locales;

class PanelLocaleForm
{
    public const ID = 'starter-kit-panel-locale';

    public static function besideField(Component $field): Component
    {
        if (! Locales::multilingual()) {
            return $field;
        }

        return Flex::make([
            $field,
            View::make('gsk-locale::panel-locale-switch')
                ->viewData(['formId' => self::ID, 'placement' => 'bottom-end'])
                ->grow(false),
        ])->verticallyAlignCenter();
    }

    public static function servesLoginPage(array $scopes): bool
    {
        foreach ($scopes as $scope) {
            if (is_string($scope) && is_a($scope, Login::class, true)) {
                return true;
            }
        }

        return false;
    }
}
