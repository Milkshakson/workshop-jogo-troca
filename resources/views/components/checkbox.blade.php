@props([
    'label' => null,
    'name' => null,
    'checked' => false,
])

@php
    $fieldName = $name ?? $attributes->get('name');
@endphp

<label class="inline-flex cursor-pointer items-center gap-3">
    <input
        type="checkbox"
        name="{{ $fieldName }}"
        value="{{ $attributes->get('value', 1) }}"
        @checked(old($fieldName, $checked))
        {{ $attributes->except('class') }}
        class="size-4 rounded border border-border-soft bg-surface-soft text-primary shadow-[0_0_0_1px_rgb(151_169_255_/_0.1)] focus:ring-2 focus:ring-primary/40 focus:ring-offset-0"
    >

    @if ($label || $slot->isNotEmpty())
        <span class="text-sm text-text-muted">{{ $label ?: $slot }}</span>
    @endif
</label>
