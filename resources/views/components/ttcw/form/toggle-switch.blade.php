@props([
    'color' => 'dark',
    'checked' => false,
    'disabled' => false,
])

@php
    $userClass = $attributes->get('class') ?? '';
    $cursor = $attributes->get('disabled') ? ' cursor-not-allowed opacity-50 ' : ' cursor-pointer ';
    $userClass = $userClass . $cursor;
    $checkedBackground = [
        'success' => 'peer-checked:bg-success',
        'primary' => 'peer-checked:bg-primary',
        'secondary' => 'peer-checked:bg-secondary',

        'custom' => 'peer-checked:bg-green-500 bg-red-500',
    ];
    $checkedBackground = $checkedBackground[$color] ?? $checkedBackground['primary'];
    $dotBackground = [
        'dark' => 'bg-gray-600 peer-checked:bg-gray-300',
        'success' => 'bg-gray-600 peer-checked:bg-green-600',
        'danger' => 'bg-gray-600 peer-checked:bg-red-600',
        'info' => 'bg-gray-600 peer-checked:bg-blue-600',

        'custom' => 'bg-gray-300 peer-checked:bg-gray-100',
    ];
    $dotBackground = $dotBackground[$color] ?? $dotBackground['dark'];
    $model =  $attributes->wire('model')->value();
    // Convert the checked prop to a boolean
    $isChecked = filter_var($checked, FILTER_VALIDATE_BOOLEAN);
@endphp

<label class="{{$userClass}} inline-flex items-center shadow-sm -z-10"
       @if($model)
           x-data="{ value: @entangle($model) }"
    @endif
>
    <div class="relative">
        @if($disabled)
        <input type="checkbox" disabled class="sr-only peer {{ $userClass }}"
        @else
            <input type="checkbox" class="sr-only peer {{ $userClass }}"
            @endif
            {{ $isChecked ? 'checked' : '' }}
            {{ $attributes->except(['checked','class']) }}>
        <div class="w-14 h-7 border border-gray-300 bg-gray-200 {{ $checkedBackground }} rounded-full transition-colors duration-300 ease-in-out"></div>
        <div class="absolute left-1 top-1 border border-gray-300 {{ $dotBackground }} size-5 rounded-full transition-transform duration-300 ease-in-out peer-checked:translate-x-7"></div>
    </div>
</label>
