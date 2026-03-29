@props([
    'variant' => 'primary',
])

@php
    $variantClasses = match ($variant) {
        'success' => 'border-success/20 bg-success/12 text-success',
        'danger' => 'border-danger/20 bg-danger/12 text-danger',
        'warning' => 'border-warning/20 bg-warning/12 text-warning',
        'info' => 'border-info/20 bg-info/12 text-info',
        'neutral' => 'border-border-soft bg-surface-soft text-text-muted',
        default => 'border-primary/20 bg-primary/12 text-primary',
    };
@endphp

<span {{ $attributes->class('inline-flex items-center rounded-full border px-3 py-1 font-label text-[10px] font-bold uppercase tracking-[0.18em] '.$variantClasses) }}>
    {{ $slot }}
</span>
