<x-t-t-c-westel-layout :showName="1">
    <x-guest-layout>
        <x-authentication-card>
            <div>
                <div class="flex justify-center items-center space-x-2 flex-1">
                    {{-- Logo en tekst links --}}
                    <a href="{{  route('home')}}">
                        <x-ttcw.logo class="w-4 h-4"/>
                    </a>
                    <a class="hidden sm:block font-medium text-lg" href="{{  route('home')}}">
                        TTC Westel
                    </a>
                </div>

                <div class="pt-2 text-sm text-gray-600">
                    {{ __('Wachtwoord vergeten? Geen probleem. Laat ons gewoon je e-mailadres weten en we sturen je een link om je wachtwoord te resetten zodat je een nieuw wachtwoord kunt kiezen.') }}
                </div>

                @session('status')
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ $value }}
                </div>
                @endsession

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="pt-2">
                        <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Email"/>
                    </div>

                    <x-ttcw.form.button class="w-full py-3 mt-2" color="primary_filled">
                        {{ __('Stuur link om wachtwoord te herstellen') }}
                    </x-ttcw.form.button>
                </form>
            </div>

        </x-authentication-card>
    </x-guest-layout>

</x-t-t-c-westel-layout>
