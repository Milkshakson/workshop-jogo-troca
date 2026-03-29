@props([
    'hover' => true,
])

<div
    {{ $attributes->class([
        'panel rounded-3xl overflow-hidden',
        'transition duration-200 hover:-translate-y-1 hover:border-primary/20 hover:shadow-[0_20px_60px_rgb(0_0_0_/_0.42),0_0_26px_rgb(151_169_255_/_0.1)]' => $hover,
    ]) }}
>
    @isset($header)
        <div class="border-b border-border-soft px-6 py-5">
            {{ $header }}
        </div>
    @endisset

    <div class="px-6 py-6">
        {{ $slot }}
    </div>
</div>
