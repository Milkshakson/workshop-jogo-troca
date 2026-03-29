@props([
    'variant' => 'primary',
    'size' => 'md',
    'loading' => false,
    'icon' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-xl border font-headline font-bold uppercase tracking-[0.18em] transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/60 focus-visible:ring-offset-2 focus-visible:ring-offset-background disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50';

    $sizeClasses = match ($size) {
        'sm' => 'min-h-10 px-4 text-[11px]',
        'lg' => 'min-h-14 px-7 text-sm',
        default => 'min-h-12 px-5 text-xs',
    };

    $variantClasses = match ($variant) {
        'secondary' => 'border-border-soft bg-surface-soft text-text shadow-[0_0_0_1px_rgb(255_255_255_/_0.02)] hover:border-primary/30 hover:bg-surface-muted hover:shadow-[0_0_22px_rgb(151_169_255_/_0.12)]',
        'danger' => 'border-danger/25 bg-danger/12 text-danger shadow-[0_0_22px_rgb(255_113_108_/_0.12)] hover:border-danger/40 hover:bg-danger/18 hover:shadow-[0_0_28px_rgb(255_113_108_/_0.2)]',
        'ghost' => 'border-transparent bg-transparent text-text-muted hover:border-border-soft hover:bg-white/4 hover:text-text',
        default => 'border-primary/30 bg-primary text-primary-ink shadow-[0_0_28px_rgb(151_169_255_/_0.24)] hover:border-primary/40 hover:bg-primary-strong hover:shadow-[0_0_36px_rgb(151_169_255_/_0.34)]',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'disabled' => $loading || $attributes->has('disabled'),
        'class' => $baseClasses.' '.$sizeClasses.' '.$variantClasses,
    ]) }}
>
    @if ($loading)
        <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="12" cy="12" r="9" class="opacity-25" stroke="currentColor" stroke-width="3"></circle>
            <path d="M21 12a9 9 0 0 0-9-9" class="opacity-90" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
        </svg>
    @elseif ($icon)
        <span class="material-symbols-outlined text-[1.1rem]" aria-hidden="true">{{ $icon }}</span>
    @endif

    <span>{{ $slot }}</span>
</button>
