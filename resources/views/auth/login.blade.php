{{-- Alex Hendrickx --}}

<x-t-t-c-westel-layout :showName="1">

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

            <x-validation-errors class="mb-4" />

            @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
            @endsession

            <form method="POST" action="{{ route('login') }}" class="">
                @csrf

                <div class="pt-2">
                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Email"/>
                </div>

                <div class="pt-2">
                    <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="Wachtwoord" />
                </div>

                {{--            <div class="block mt-4">--}}
                {{--                <label for="remember_me" class="flex items-center">--}}
                {{--                    <x-checkbox id="remember_me" name="remember" />--}}
                {{--                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>--}}
                {{--                </label>--}}
                {{--            </div>--}}




                <x-ttcw.form.button class="w-full py-3 mt-2" color="primary_filled">
                    {{ __('Log in') }}
                </x-ttcw.form.button>

                @if (Route::has('password.request'))
                    <div class="pt-2 flex flex-row justify-between gap-y-2">
                        <a class=" text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                        <a class="text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('register') }}">
                            Ik heb geen account
                        </a>
                    </div>
                @endif
            </form>
        </div>

    </x-authentication-card>
</x-t-t-c-westel-layout>
