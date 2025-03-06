@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 border-b-2 border-primary text-sm font-medium leading-5 text-whiteTexture focus:outline-none focus:border-primary transition duration-150 ease-in-out bg-primary rounded'
            : 'inline-flex items-center px-1 border-b-2 border-transparent text-sm font-medium leading-5 text-black2 hover:bg-primary hover:rounded hover:text-whiteTexture focus:outline-none focus:border-primary transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
