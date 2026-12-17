<?php

namespace GordeevPro\StarterKit\Http\Controllers;

use GordeevPro\StarterKit\Locales\Locales;
use GordeevPro\StarterKit\Locales\PanelLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SwitchPanelLocaleController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $locale = $request->input('locale');

        if (Locales::multilingual() && Locales::isSupported($locale)) {
            PanelLocale::remember($request, $locale);
        }

        $back = url()->previous();
        $isSameHost = parse_url($back, PHP_URL_HOST) === $request->getHost();

        return redirect()->to($isSameHost ? $back : (filament()->getCurrentOrDefaultPanel()?->getUrl() ?? url('/')));
    }
}
