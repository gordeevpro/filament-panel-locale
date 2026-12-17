<?php

namespace GordeevPro\StarterKit\Filament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use GordeevPro\StarterKit\Http\Controllers\SwitchPanelLocaleController;
use GordeevPro\StarterKit\Http\Middleware\ApplyPanelLocale;
use GordeevPro\StarterKit\Locales\Locales;
use Illuminate\Support\Facades\Route;

final class PanelLocalePlugin implements Plugin
{
    public function getId(): string
    {
        return 'gsk-panel-locale';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->middleware([ApplyPanelLocale::class], isPersistent: true)
            ->routes(fn () => Route::post('starter-kit/locale', SwitchPanelLocaleController::class)
                ->middleware('throttle:30,1')
                ->name('starter-kit.panel-locale'))
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => Locales::multilingual() ? view('gsk-locale::panel-locale-switch')->render() : '',
            )
            ->renderHook(
                PanelsRenderHook::SIMPLE_LAYOUT_END,
                fn (array $scopes = []): string => match (true) {
                    ! Locales::multilingual() => '',
                    PanelLocaleForm::servesLoginPage($scopes) => view('gsk-locale::panel-locale-form')->render(),
                    default => view('gsk-locale::panel-locale-switch', ['class' => 'fi-simple-locale absolute bottom-2 end-4 md:end-6 lg:end-8', 'placement' => 'top-end'])->render(),
                },
            );
    }

    public function boot(Panel $panel): void {}
}
