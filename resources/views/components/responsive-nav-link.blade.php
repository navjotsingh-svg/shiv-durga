@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 rounded-lg text-start text-base font-semibold text-white bg-white/15'
            : 'block w-full ps-3 pe-4 py-2 rounded-lg text-start text-base font-medium text-orange-100 hover:text-white hover:bg-white/10 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
