@props([
    'variant' => 'info',
    'dismissible' => true,
])

@php
    $styles = match ($variant) {
        'success' => ['icon' => 'check_circle', 'class' => 'border-success/20 bg-success/10 text-success'],
        'error' => ['icon' => 'error', 'class' => 'border-danger/20 bg-danger/10 text-danger'],
        'warning' => ['icon' => 'warning', 'class' => 'border-warning/20 bg-warning/10 text-warning'],
        default => ['icon' => 'info', 'class' => 'border-info/20 bg-info/10 text-info'],
    };
@endphp

<div x-data="{ visible: true }" x-show="visible" x-transition.opacity.duration.200ms {{ $attributes->class('rounded-2xl border px-4 py-3 '.$styles['class']) }}>
    <div class="flex items-start gap-3">
        <span class="material-symbols-outlined mt-0.5 text-lg">{{ $styles['icon'] }}</span>

        <div class="min-w-0 flex-1 text-sm leading-6">
            {{ $slot }}
        </div>

        @if ($dismissible)
            <button type="button" class="inline-flex size-7 items-center justify-center rounded-full text-current/80 transition hover:bg-white/8 hover:text-current" x-on:click="visible = false">
                <span class="material-symbols-outlined text-base">close</span>
            </button>
        @endif
    </div>
</div>
