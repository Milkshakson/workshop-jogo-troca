@props([
    'label' => null,
    'name' => null,
    'options' => [],
    'placeholder' => 'Selecione uma opção',
    'error' => null,
    'value' => null,
])

@php
    $fieldName = $name ?? $attributes->get('name');
    $selectedValue = old($fieldName, $value);
    $message = $error ?: ($fieldName ? $errors->first($fieldName) : null);
@endphp

<div {{ $attributes->only('class')->class('space-y-2') }}>
    @if ($label)
        <label @if($fieldName) for="{{ $fieldName }}" @endif class="ml-1 block font-label text-[10px] font-bold uppercase tracking-[0.22em] text-text-muted">
            {{ $label }}
        </label>
    @endif

    <div class="relative">
        <select
            @if($fieldName) id="{{ $fieldName }}" @endif
            name="{{ $fieldName }}"
            {{ $attributes->except('class', 'options', 'placeholder', 'value') }}
            @class([
                'w-full appearance-none rounded-xl border bg-surface-soft/85 px-4 py-3.5 pr-11 text-sm text-text outline-none transition',
                'border-danger/35' => $message,
                'border-border-soft hover:border-primary/20 focus:border-primary/40 focus:shadow-[0_0_0_1px_rgb(151_169_255_/_0.16),0_0_26px_rgb(151_169_255_/_0.12)]' => ! $message,
            ])
        >
            <option value="">{{ $placeholder }}</option>

            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $selectedValue === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>

        <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-text-soft">expand_more</span>
    </div>

    @if ($message)
        <p class="ml-1 text-xs text-danger">{{ $message }}</p>
    @endif
</div>
