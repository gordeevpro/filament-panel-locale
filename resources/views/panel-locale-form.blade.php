<form id="{{ \GordeevPro\StarterKit\Filament\PanelLocaleForm::ID }}" method="POST" action="{{ filament()->getCurrentOrDefaultPanel()->route('starter-kit.panel-locale') }}" hidden>
    @csrf
</form>
