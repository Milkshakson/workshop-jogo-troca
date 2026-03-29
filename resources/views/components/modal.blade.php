@props([
    'open' => false,
    'maxWidth' => 'max-w-2xl',
    'closeable' => true,
])

<div
    x-data="{ open: @js($open) }"
    x-on:open-modal.window="open = $event.detail === '{{ $attributes->get('name') }}'"
    x-on:close-modal.window="if (!$event.detail || $event.detail === '{{ $attributes->get('name') }}') open = false"
    x-on:keydown.escape.window="@if($closeable) open = false @endif"
    x-cloak
>
    <div
        x-show="open"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
        x-transition.opacity.duration.200ms
    >
        <div class="absolute inset-0 bg-background/80 backdrop-blur-sm" @if($closeable) x-on:click="open = false" @endif></div>

        <div
            x-show="open"
            x-transition:enter="transition duration-200 ease-out"
            x-transition:enter-start="translate-y-4 opacity-0 scale-95"
            x-transition:enter-end="translate-y-0 opacity-100 scale-100"
            x-transition:leave="transition duration-150 ease-in"
            x-transition:leave-start="translate-y-0 opacity-100 scale-100"
            x-transition:leave-end="translate-y-4 opacity-0 scale-95"
            {{ $attributes->except('name')->class([$maxWidth, 'panel relative z-10 w-full rounded-3xl']) }}
        >
            <div class="flex items-center justify-between gap-4 border-b border-border-soft px-6 py-5">
                <div class="min-w-0">
                    @isset($title)
                        <div class="font-headline text-lg font-bold text-text">{{ $title }}</div>
                    @endisset
                </div>

                @if ($closeable)
                    <button type="button" class="inline-flex size-10 items-center justify-center rounded-full border border-border-soft bg-surface-soft text-text-muted transition hover:border-primary/25 hover:text-text" x-on:click="open = false">
                        <span class="material-symbols-outlined text-lg">close</span>
                    </button>
                @endif
            </div>

            <div class="px-6 py-6">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-border-soft px-6 py-5">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
