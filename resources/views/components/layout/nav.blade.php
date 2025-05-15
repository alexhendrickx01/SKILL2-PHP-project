<nav x-data="{ open: false }" class="container mx-auto p-4 flex items-center justify-between">
    {{-- left navigation --}}
    <div class="flex items-center space-x-2 flex-1">
        {{-- Logo en tekst links --}}
        <a href="{{route('home')}}">
            <x-ttcw.logo class="w-4 h-4"/>
        </a>
        <a class="hidden sm:block font-medium text-lg" href="{{route('home')}}">
            TTC Westel
        </a>
    </div>

    {{-- Center navigation --}}
    <div class="flex space-x-4">

        @auth
            {{-- Kandidaat leden --}}
            @if(auth()->user()->type_id >= 3)
                <x-nav-link href="{{  route('home')}}">Home</x-nav-link>

                <div x-data="{ open: false }" class="relative">
                    <x-nav-link :active="request()->routeIs('aanwezigheid') || request()->routeIs('trainings') || request()->routeIs('matches')" x-on:click="open = !open" x-on:click.away="open = false" class="relative cursor-pointer">
                        Aanwezigheid
                        <x-phosphor-caret-down class="size-4" x-show="!open"/>
                        <x-phosphor-caret-up class="size-4" x-show="open"/>
                    </x-nav-link>
                    <div x-show="open" x-cloak class="absolute mt-2 flex flex-col space-y-2 bg-white shadow-lg p-2 w-max min-w-full left-0">
                        <x-nav-link href="{{ route('trainings') }}">Trainingen</x-nav-link>
                        <x-nav-link href="{{ route('matches') }}">Wedstrijden</x-nav-link>
                    </div>
                </div>
                <x-nav-link href="{{ route('groepsaankoop') }}" :active="request()->routeIs('groepsaankoop')">Materiaal</x-nav-link>
            @endif
            @if(auth()->user()->type_id >= 2)
            <x-nav-link href=" {{ route('registration') }}" :active="request()->routeIs('registration')">Inschrijven</x-nav-link>

            @endif
        @endauth


        {{-- Dit is niet nodig hier --}}
{{--        <div x-data="{ open: false }" class="relative">--}}
{{--            <x-nav-link :active="request()->routeIs('wedstrijden')" x-on:click="open = !open" x-on:click.away="open = false" class="relative cursor-pointer">--}}
{{--                Wedstrijden--}}
{{--                <x-phosphor-caret-down class="size-4" x-show="!open"/>--}}
{{--                <x-phosphor-caret-up class="size-4" x-show="open"/>--}}
{{--            </x-nav-link>--}}
{{--            <div x-show="open" x-cloak class="absolute mt-2 flex flex-col space-y-2 bg-white shadow-lg p-2 w-max min-w-full left-0">--}}
{{--                <x-nav-link href="{{ route('trainer.selectie') }}">Ploegopstellingen</x-nav-link>--}}
{{--                <x-nav-link href="">Live Score</x-nav-link>--}}
{{--            </div>--}}
{{--        </div>--}}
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
                @if(auth()->user()->type_id == 4)
                    <div class="block px-4 py-2 text-xs text-gray-400">Trainer</div>
                    <x-dropdown-link href="{{ route('trainer.training-inplannen') }}">Trainingen inplannen</x-dropdown-link>
                    <x-dropdown-link href="{{ route('trainer.selectie') }}">Ploeg opstelling genereren</x-dropdown-link>
                @endif


                {{-- Interclubleiders --}}
                @if(auth()->user()->type_id >= 5)
                    <div class="block px-4 py-2 text-xs text-gray-400">Interclubleiders</div>
                    <x-dropdown-link href="#">Live score ingeven (under development)</x-dropdown-link>
                    <x-dropdown-link href="#">Tegenstander data beheren (under development)</x-dropdown-link>
                @endif


                {{-- Bestuursleden --}}
                @if(auth()->user()->type_id >= 6)
                    <div class="block px-4 py-2 text-xs text-gray-400">Bestuursleden</div>
                    <x-dropdown-link href="{{ route('admin.groepsaankoop') }}">Materiaal beheren (under development)</x-dropdown-link>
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
{{--            <x-ttcw.form.button href="{{ route('login') }}" :active="request()->routeIs('login')"  color="primary_filled">--}}
{{--                Login--}}
{{--            </x-ttcw.form.button>--}}
            <x-ttcw.form.button href="{{ route('login') }}" :active="request()->routeIs('login')" color="primary_filled">
                Login
            </x-ttcw.form.button>

            <x-ttcw.form.button href="{{ route('register') }}" class="bg-white !text-red-700 border-y-primary border-x-primary hover:bg-red-500/10">
                Registreren
            </x-ttcw.form.button>

        @endguest
    </div>
</nav>
