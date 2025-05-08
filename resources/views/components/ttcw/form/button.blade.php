@props([
    'color' => 'dark',  // default value is 'dark'
    'disabled' => false,  // default value is false
    'href' => null,  // default value is null
])

@php
    $disabled = filter_var($disabled, FILTER_VALIDATE_BOOLEAN);
    $options = [
        'dark' => 'bg-gray-800 hover:bg-gray-700 active:bg-gray-900 focus:border-gray-900 focus:ring-gray-300',

        'primary_filled' => 'bg-primary hover:bg-primary-dark active:bg-primary-darker focus:border-primary-dark focus:ring-primary-dark',

        'secondary' => 'bg-white !text-[#7BBCC4] hover:bg-secondary/10 active:bg-secondary/20 focus:border-secondary focus:ring-secondary',
        'success' => 'bg-success hover:bg-success-dark active:bg-success-darker focus:border-success-dark focus:ring-success-dark',
        'black2' => 'bg-black2 hover:bg-black2-dark active:bg-black2-darker focus:border-black2-dark focus:ring-black2-dark',
        'secondary_filled' => 'bg-secondary hover:bg-secondary-darker active:bg-secondary-darker focus:border-secondary-dark focus:ring-secondary-dark',

    ];
    $style = $options[$color] ?? $options['dark'];
    if($disabled) {
        $style .= $options['black2'] .' cursor-not-allowed disabled:opacity-25 ';
    }
@endphp

@if($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => "
                $style
                inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150"
        ]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        {{ $attributes->merge([
            'type' => 'submit',
            'class' => "
                $style
                inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest 'focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-transparent'
 transition ease-in-out duration-150"
        ]) }}
        {{ $disabled ? 'disabled' : '' }}
    >
        {{ $slot }}
    </button>
@endif
