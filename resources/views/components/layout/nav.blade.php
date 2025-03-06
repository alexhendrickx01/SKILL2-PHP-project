<nav class="container mx-auto p-4 flex items-center justify-between">
    {{-- left navigation --}}
    <div class="flex items-center space-x-2 flex-1">
        {{-- Logo en tekst links --}}
        <a>
            <x-ttcw.logo class="w-8 h-8"/>
        </a>
        <a class="hidden sm:block font-medium text-lg">
            TTC Westel
        </a>
    </div>

    {{-- Center navigation --}}
    <div class="flex space-x-4">
        <x-nav-link :active="request()->routeIs('home')">Home</x-nav-link>
        <x-nav-link :active="request()->routeIs('aanwezigheid')">Aanwezigheid</x-nav-link>
        <x-nav-link :active="request()->routeIs('materiaal')">Materiaal</x-nav-link>
        <x-nav-link :active="request()->routeIs('inschrijven')">Inschrijven</x-nav-link>
        <x-nav-link :active="request()->routeIs('trainingen')">Trainingen</x-nav-link>
    </div>

    {{-- right navigation --}}
    <div class="flex items-center space-x-2 flex-1 justify-end">
        @auth


        <x-dropdown align="right" width="48">
            {{-- avatar --}}
            <x-slot name="trigger">
                @livewire('partials.avatar')
            </x-slot>
            <x-slot name="content">
                {{-- all users --}}
                <x-dropdown-link href="{{ route('profile.show') }}">Account</x-dropdown-link>
                <div class="border-t border-gray-100"></div>
                {{-- admins only (lid) --}}
                {{--                    @if(auth()->user()->type_id == 2)--}}
                <div class="block px-4 py-2 text-xs text-gray-400">Admin</div>
                <x-dropdown-link>Home</x-dropdown-link>
                <x-dropdown-link>Aanwezigheid</x-dropdown-link>
                <x-dropdown-link>Materiaal</x-dropdown-link>
                <x-dropdown-link>Inschrijven</x-dropdown-link>
                <x-dropdown-link>Wedstrijd</x-dropdown-link>
                {{--                    @endif--}}
                {{-- beheren only (bestuurslid) --}}
                {{--                    @if(auth()->user()->type_id == 5)--}}
                <div class="block px-4 py-2 text-xs text-gray-400">Beheren</div>
                <x-dropdown-link>Home</x-dropdown-link>
                <x-dropdown-link>Inschrijvingen</x-dropdown-link>
                <x-dropdown-link>Livescore</x-dropdown-link>
                <x-dropdown-link>Inplannen</x-dropdown-link>
                <x-dropdown-link>Ploegopstellingen</x-dropdown-link>
                <x-dropdown-link>Competitiedata</x-dropdown-link>
                {{--                    @endif--}}

                {{-- logout --}}
                <div class="border-t border-gray-100"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition">Uitloggen</button>
                </form>
                <div class="border-t border-gray-100"></div>
            </x-slot>
        </x-dropdown>
        @endauth
        @guest
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Inloggen
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Registreren
                    </a>
        @endguest
    </div>
</nav>
