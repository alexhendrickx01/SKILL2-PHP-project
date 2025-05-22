{{--Senne Fabri - R0987051 & Alex Hendrickx - R0892196--}}
<nav x-data="{ mobileMenuOpen: false }" class="container mx-auto p-4 flex flex-wrap items-center justify-between z-40 relative">
    {{-- left navigation --}}
    <div class="flex items-center space-x-2">
        {{-- Logo en tekst links --}}
        <a href="{{route('home')}}" class="flex items-center space-x-2">
            <x-ttcw.logo class="w-5 h-5 sm:w-4 sm:h-4"/>
            <span class="font-medium text-lg">TTC Westel</span>
        </a>
    </div>

    {{-- Hamburger menu voor mobiel --}}
    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden flex items-center p-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-show="!mobileMenuOpen">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-show="mobileMenuOpen" x-cloak>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    {{-- Menu items - Desktop en Mobiel --}}
    <div x-show="mobileMenuOpen"
         x-cloak
         class="w-full md:flex md:w-auto md:order-1 flex-col md:flex-row mt-4 md:mt-0 md:space-x-4 md:!block"
         @click.away="mobileMenuOpen = false">

        @auth
            {{-- Desktop navigatie - alleen zichtbaar op grote schermen --}}
            <div class="hidden md:flex md:space-x-4">
                <x-nav-link href="{{  route('home')}}" :active="request()->routeIs('home')" class="block py-2 md:py-0 border-b md:border-b-0 border-gray-200">Home</x-nav-link>

                {{-- Kandidaat leden --}}
                @if(auth()->user()->type_id >= 3)
                    <div x-data="{ dropdownOpen: false }" class="relative block py-2 md:py-0 border-b md:border-b-0 border-gray-200">
                        <x-nav-link :active="request()->routeIs('aanwezigheid') || request()->routeIs('trainings') || request()->routeIs('matches')"
                                    x-on:click="dropdownOpen = !dropdownOpen"
                                    @click.away="dropdownOpen = false"
                                    class="relative cursor-pointer flex items-center justify-between w-full md:w-auto">
                            <span>Aanwezigheid</span>
                            <x-phosphor-caret-down class="size-4 ml-1" x-show="!dropdownOpen"/>
                            <x-phosphor-caret-up class="size-4 ml-1" x-show="dropdownOpen" x-cloak/>
                        </x-nav-link>
                        <div x-show="dropdownOpen" x-cloak
                             class="md:absolute static mt-2 flex flex-col space-y-2 bg-white md:shadow-lg p-2 w-full md:w-max md:min-w-full left-0 pl-4 md:pl-2">
                            <x-nav-link href="{{ route('trainings') }}" :active="request()->routeIs('trainings')">Trainingen</x-nav-link>
                            <x-nav-link href="{{ route('matches') }}" :active="request()->routeIs('matches')">Wedstrijden</x-nav-link>
                        </div>
                    </div>
                    <x-nav-link href="{{ route('groepsaankoop') }}" :active="request()->routeIs('groepsaankoop')" class="block py-2 md:py-0 border-b md:border-b-0 border-gray-200">Materiaal</x-nav-link>
                @endif
                @if(auth()->user()->type_id >= 2)
                    <x-nav-link href=" {{ route('registration') }}" :active="request()->routeIs('registration')" class="block py-2 md:py-0 border-b md:border-b-0 border-gray-200">Inschrijven</x-nav-link>
                @endif
            </div>

            {{-- Mobiele navigatie - alleen zichtbaar op kleine schermen --}}
            <div class="md:hidden flex flex-col space-y-2">
                {{-- Avatar + Account link --}}
                <div class="flex items-center space-x-2 py-2 border-b border-gray-200">
                    @livewire('partials.avatar')
                    <x-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">Account</x-nav-link>
                </div>

                {{-- Home --}}
                <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')" class="block py-2 border-b border-gray-200">Home</x-nav-link>

                {{-- Kandidaat lid sectie --}}
                @if(auth()->user()->type_id == 2)
                    <div class="block py-2 text-xs text-gray-400 font-medium">Kandidaat lid</div>
                    <x-nav-link href="{{ route('registration') }}" :active="request()->routeIs('registration')" class="block py-2 pl-4 border-b border-gray-200">
                        Inschrijven
                    </x-nav-link>
                @endif

                {{-- Leden sectie --}}
                @if(auth()->user()->type_id >= 3)
                    <div class="block py-2 text-xs text-gray-400 font-medium">Leden</div>
                    <x-nav-link href="{{ route('trainings') }}" :active="request()->routeIs('trainings')" class="block py-2 pl-4 border-b border-gray-200">Aanwezigheid Training</x-nav-link>
                    <x-nav-link href="{{ route('matches') }}" :active="request()->routeIs('matches')" class="block py-2 pl-4 border-b border-gray-200">Aanwezigheid Wedstrijd</x-nav-link>
                    <x-nav-link href="{{ route('groepsaankoop') }}" :active="request()->routeIs('groepsaankoop')" class="block py-2 pl-4 border-b border-gray-200">Materiaal</x-nav-link>
                    @if(auth()->user()->type_id >= 2)
                        <x-nav-link href="{{ route('registration') }}" :active="request()->routeIs('registration')" class="block py-2 pl-4 border-b border-gray-200">Inschrijven</x-nav-link>
                    @endif
                @endif

                {{-- Trainer sectie --}}
                @if(auth()->user()->type_id >= 4)
                    <div class="block py-2 text-xs text-gray-400 font-medium">Trainer</div>
                    <x-nav-link href="{{ route('trainer.training-inplannen') }}" :active="request()->routeIs('trainer.training-inplannen')" class="block py-2 pl-4 border-b border-gray-200">Trainingen inplannen</x-nav-link>
                    <x-nav-link href="{{ route('trainer.selectie') }}" :active="request()->routeIs('trainer.selectie')" class="block py-2 pl-4 border-b border-gray-200">Ploeg opstelling genereren</x-nav-link>
                @endif

                {{-- Interclubleiders sectie --}}
                @if(auth()->user()->type_id >= 5)
                    <div class="block py-2 text-xs text-gray-400 font-medium">Interclubleiders</div>
                    <x-nav-link href="{{ route('admin.livescore') }}" :active="request()->routeIs('admin.livescore')" class="block py-2 pl-4 border-b border-gray-200">Live scores ingeven</x-nav-link>
                @endif

                {{-- Bestuursleden sectie --}}
                @if(auth()->user()->type_id >= 6)
                    <div class="block py-2 text-xs text-gray-400 font-medium">Bestuursleden</div>
                    <x-nav-link href="{{ route('admin.groepsaankoop') }}" :active="request()->routeIs('admin.groepsaankoop')" class="block py-2 pl-4 border-b border-gray-200">Materiaal beheren</x-nav-link>
                @endif

                {{-- Voorzitter sectie --}}
                @if(auth()->user()->type_id == 7)
                    <div class="block py-2 text-xs text-gray-400 font-medium">Voorzitter</div>
                    <x-nav-link href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users')" class="block py-2 pl-4 border-b border-gray-200">Leden beheren</x-nav-link>
                    <x-nav-link href="{{ route('admin.mails') }}" :active="request()->routeIs('admin.mails')" class="block py-2 pl-4 border-b border-gray-200">Mails beheren</x-nav-link>
                    <x-nav-link href="{{ route('admin.seasons') }}" :active="request()->routeIs('admin.seasons')" class="block py-2 pl-4 border-b border-gray-200">Seizoen beheren</x-nav-link>
                    <x-nav-link href="{{ route('admin.approval') }}" :active="request()->routeIs('admin.approval')" class="block py-2 pl-4 border-b border-gray-200">Inschrijvingen keuren</x-nav-link>
                    <x-nav-link href="{{ route('admin.registrations') }}" :active="request()->routeIs('admin.registrations')" class="block py-2 pl-4 border-b border-gray-200">Inschrijvingen en klassementen beheren</x-nav-link>
                @endif

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}" class="py-2">
                    @csrf
                    <button type="submit" class="block w-full text-left py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition border-b border-gray-200">Uitloggen</button>
                </form>
            </div>
        @endauth

        @guest
            {{-- Mobiele navigatie voor guests --}}
            <div class="md:hidden flex flex-col space-y-4 py-4">
                <div class="flex space-x-2 justify-center">
                    <x-ttcw.form.button href="{{ route('login') }}" :active="request()->routeIs('login')" color="primary_filled">
                        Login
                    </x-ttcw.form.button>
                    <x-ttcw.form.button href="{{ route('register') }}" class="bg-white !text-red-700 border-y-primary border-x-primary hover:bg-red-500/10">
                        Registreren
                    </x-ttcw.form.button>
                </div>
            </div>
        @endguest
    </div>

    {{-- right navigation - alleen op desktop --}}
    <div class="hidden md:flex items-center space-x-2 md:order-2">
        @auth
            <x-dropdown align="right" width="48">
                {{-- avatar --}}
                <x-slot name="trigger">
                    @livewire('partials.avatar')
                </x-slot>
                <x-slot name="content">
                    <div class="max-h-[80vh] overflow-y-auto">
                        {{-- all users --}}
                        <x-dropdown-link href="{{ route('profile.show') }}">Account</x-dropdown-link>
                        <div class="border-t border-gray-100"></div>

                        {{-- home --}}
                        <x-dropdown-link href="{{ route('home') }}">Home</x-dropdown-link>

                        {{-- Kandidaat leden --}}
                        @if(auth()->user()->type_id == 2)
                            <div class="block px-4 py-2 text-xs text-gray-400">Kandidaat lid</div>
                            <x-dropdown-link href="{{ route('registration') }}" :active="request()->routeIs('registration')">
                                Inschrijven
                            </x-dropdown-link>
                        @endif

                        {{-- Leden --}}
                        @if(auth()->user()->type_id >= 3)
                            <div class="block px-4 py-2 text-xs text-gray-400">Leden</div>
                            <x-dropdown-link href="{{ route('trainings') }}">Aanwezigheid Training</x-dropdown-link>
                            <x-dropdown-link href="{{ route('matches') }}">Aanwezigheid Wedstrijd</x-dropdown-link>
                        @endif

                        {{-- trainers --}}
                        @if(auth()->user()->type_id >= 4)
                            <div class="block px-4 py-2 text-xs text-gray-400">Trainer</div>
                            <x-dropdown-link href="{{ route('trainer.training-inplannen') }}">Trainingen inplannen</x-dropdown-link>
                            <x-dropdown-link href="{{ route('trainer.selectie') }}">Ploeg opstelling genereren</x-dropdown-link>
                        @endif

                        {{-- Interclubleiders --}}
                        @if(auth()->user()->type_id >= 5)
                            <div class="block px-4 py-2 text-xs text-gray-400">Interclubleiders</div>
                            <x-dropdown-link href="{{ route('admin.livescore') }}">Live scores ingeven</x-dropdown-link>
                            {{--                            <x-dropdown-link href="{{ route('admin.tegenstander') }}">Tegenstander data beheren</x-dropdown-link>--}}
                        @endif

                        {{-- Bestuursleden --}}
                        @if(auth()->user()->type_id >= 6)
                            <div class="block px-4 py-2 text-xs text-gray-400">Bestuursleden</div>
                            <x-dropdown-link href="{{ route('admin.groepsaankoop') }}">Materiaal beheren</x-dropdown-link>
                        @endif

                        {{-- Voorzitter --}}
                        @if(auth()->user()->type_id == 7)
                            <div class="block px-4 py-2 text-xs text-gray-400">Voorzitter</div>
                            <x-dropdown-link href="{{ route('admin.users') }}">Leden beheren</x-dropdown-link>
                            <x-dropdown-link href="{{ route('admin.mails') }}">Mails beheren</x-dropdown-link>
                            <x-dropdown-link href="{{ route('admin.seasons') }}">Seizoen beheren</x-dropdown-link>
                            <x-dropdown-link href="{{ route('admin.approval') }}">Inschrijvingen keuren</x-dropdown-link>
                            <x-dropdown-link href="{{ route('admin.registrations') }}">Inschrijvingen en klassementen beheren</x-dropdown-link>
                        @endif

                        {{-- logout --}}
                        <div class="border-t border-gray-100"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition">Uitloggen</button>
                        </form>
                        <div class="border-t border-gray-100"></div>
                    </div>
                </x-slot>
            </x-dropdown>
        @endauth
        @guest
            <div class="flex space-x-2">
                <x-ttcw.form.button href="{{ route('login') }}" :active="request()->routeIs('login')" color="primary_filled">
                    Login
                </x-ttcw.form.button>

                <x-ttcw.form.button href="{{ route('register') }}" class="hidden sm:flex bg-white !text-red-700 border-y-primary border-x-primary hover:bg-red-500/10">
                    Registreren
                </x-ttcw.form.button>
            </div>
        @endguest
    </div>
</nav>
