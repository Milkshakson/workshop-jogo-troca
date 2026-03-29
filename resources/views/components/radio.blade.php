@props([
    'label' => null,
    'name' => null,
    'checked' => false,
    'value' => null,
])

@php
    $fieldName = $name ?? $attributes->get('name');
@endphp

<label class="inline-flex cursor-pointer items-center gap-3">
    <input
        type="radio"
        name="{{ $fieldName }}"
        value="{{ $value ?? $attributes->get('value') }}"
        @checked(old($fieldName) == ($value ?? $attributes->get('value')) || (old($fieldName) === null && $checked))
        {{ $attributes->except('class') }}
        class="size-4 border border-border-soft bg-surface-soft text-primary focus:ring-2 focus:ring-primary/40 focus:ring-offset-0"
    >

    @if ($label || $slot->isNotEmpty())
        <span class="text-sm text-text-muted">{{ $label ?: $slot }}</span>
    @endif
</label>
