{{--Senne Fabri - R0987051--}}
<!DOCTYPE html>
<html lang="{{ config('app.locale', 'en') }}">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'Welcome to TTC Westel' }}">
    <meta name="developer" content="{{ $developer ?? 'Asan Yousoupov' }}">
    <title>{{ $title ?? 'TTC Westel' }}</title>
    <!-- Add this in your <head> section -->
    {{--    <x-layout.favicons />--}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased">
<div class="flex flex-col space-y-2 min-h-screen text-gray-800 bg-gray-100">
    <header class="shadow bg-white/70 sticky inset-0 backdrop-blur-sm z-10">
        {{--  Navigation  --}}
        <x-layout.nav />
    </header>
    <main class="container mx-auto flex-1 px-4">
        {{-- Title --}}
        <h1 class="text-4xl mb-4 font-bold text-center mt-5">
            {{ $subtitle ?? $title ?? "" }}
        </h1>
        {{-- Main content --}}
        {{ $slot }}
    </main>
    <x-layout.footer :developer="(string)($developer ?? '')" :showName="$showName ?? 0"  />
</div>
@stack('script')
@livewireScripts
</body>
</html>
