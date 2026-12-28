@php
    $current = app()->getLocale();
    $formId = $formId ?? null;
    $tag = $formId ? 'div' : 'form';
    $resolvedFormId = $formId ?: 'panel-locale-form-' . \Illuminate\Support\Str::random(8);
@endphp
<{{ $tag }} @unless($formId) id="{{ $resolvedFormId }}" method="POST" action="{{ filament()->getCurrentOrDefaultPanel()->route('starter-kit.panel-locale') }}" @endunless class="{{ $class ?? '' }}" data-locale-switch="panel">
    @unless($formId)
        @csrf
    @endunless
    <x-filament::dropdown :placement="$placement ?? 'bottom-end'" width="fi-locale-menu" shift teleport>
        <x-slot name="trigger">
            <x-filament::button
                type="button"
                size="sm"
                color="gray"
                aria-haspopup="menu"
                :aria-label="__('gsk-locale::locales.interface_language', ['language' => \GordeevPro\StarterKit\Locales\Locales::label($current)])"
                data-panel-locale-trigger
            >
                {{ \GordeevPro\StarterKit\Locales\Locales::short($current) }}
            </x-filament::button>
        </x-slot>

        <x-filament::dropdown.list>
            @foreach (\GordeevPro\StarterKit\Locales\Locales::all() as $code => $label)
                <x-filament::dropdown.list.item
                    type="submit"
                    name="locale"
                    :value="$code"
                    :form="$resolvedFormId"
                    :color="$code === $current ? 'primary' : 'gray'"
                    :lang="\GordeevPro\StarterKit\Locales\Locales::htmlLang($code)"
                    :aria-current="$code === $current ? 'true' : null"
                    :data-panel-locale="$code"
                >
                    {{ $label }}
                </x-filament::dropdown.list.item>
            @endforeach
        </x-filament::dropdown.list>
    </x-filament::dropdown>
</{{ $tag }}>
