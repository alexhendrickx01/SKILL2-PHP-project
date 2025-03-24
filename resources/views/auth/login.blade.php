<x-t-t-c-westel-layout>

    <x-authentication-card class="flex items-center justify-center h-96 bg-gray-100">

        <div class="text-right align-text-top mt-4 font-light">
            <a href="{{ route('register') }}">
                Ik heb geen account
            </a>
        </div>
{{--        <x-slot name="logo">--}}
{{--            <x-authentication-card-logo />--}}
{{--        </x-slot>--}}

        <x-slot name="title">Login</x-slot>


        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}" class="py-36">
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

            <x-ttcw.form.button class="w-full py-3 mt-2 text-center" color="primary_filled">
                {{ __('Log in') }}
            </x-ttcw.form.button>

            @if (Route::has('password.request'))
                <div class="pt-2 block text-center">
                    <a class=" text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                </div>
            @endif
        </form>
    </x-authentication-card>
</x-t-t-c-westel-layout>
