@props([
    'label' => null,
    'name' => null,
    'error' => null,
])

@php
    $fieldName = $name ?? $attributes->get('name');
    $message = $error ?: ($fieldName ? $errors->first($fieldName) : null);
    $inputClasses = 'w-full rounded-xl border bg-surface-soft/85 py-3.5 pr-4 text-sm text-text placeholder:text-text-soft/70 outline-none transition focus:border-primary/40 focus:shadow-[0_0_0_1px_rgb(151_169_255_/_0.16),0_0_26px_rgb(151_169_255_/_0.12)]';
    $inputClasses .= $slot->isNotEmpty() ? ' pl-12' : ' pl-4';
    $inputClasses .= $message ? ' border-danger/35' : ' border-border-soft hover:border-primary/20';
@endphp

<div {{ $attributes->only('class')->class('space-y-2') }}>
    @if ($label)
        <label @if($fieldName) for="{{ $fieldName }}" @endif class="ml-1 block font-label text-[10px] font-bold uppercase tracking-[0.22em] text-text-muted">
            {{ $label }}
        </label>
    @endif

    <div class="group relative">
        @if ($slot->isNotEmpty())
            <div class="pointer-events-none absolute inset-y-0 left-0 flex w-12 items-center justify-center text-text-soft transition group-focus-within:text-primary">
                {{ $slot }}
            </div>
        @endif

        <input
            @if($fieldName) id="{{ $fieldName }}" @endif
            name="{{ $fieldName }}"
            {{ $attributes->except('class') }}
            @class([$inputClasses])
        />
    </div>

    @if ($message)
        <p class="ml-1 text-xs text-danger">{{ $message }}</p>
    @endif
</div>
