@props([
    'color' => 'blue',
    'size' => 'md',
])

@php
    $sizes = match ($size) {
        'sm' => 'size-3',
        'lg' => 'size-6',
        default => 'size-4',
    };

    $styles = match ($color) {
        'red' => 'bg-token-red token-glow-red',
        'green' => 'bg-token-green token-glow-green',
        'white' => 'bg-token-white ring-1 ring-white/20 token-glow-white',
        'yellow' => 'bg-token-yellow token-glow-yellow',
        default => 'bg-token-blue token-glow-blue',
    };
@endphp

<span {{ $attributes->class('inline-flex shrink-0 rounded-full '.$sizes.' '.$styles) }}></span>
