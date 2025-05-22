{{--Senne Fabri - R0987051--}}
<x-t-t-c-westel-layout :showName="2">
    <x-slot name="description">Welkom bij Tafeltennisclub Westel! Of je nu een beginner bent of een ervaren speler, bij ons kun je je vaardigheden ontwikkelen en genieten van een gezellige sfeer. Doe mee met onze trainingen en beleef de sport van tafeltennis!</x-slot>
    {{--    <x-slot name="title">Tafeltennisclub Westel - LK060</x-slot>--}}


    {{--    Zonder account: ----------------------------------------------------------}}
    @if(auth()->guest() || in_array(auth()->user()->type_id, [1, 2]))
        <div class="bg-gray-100 font-sans">
            <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-6 sm:space-y-10">
                <!-- Hero section -->
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                    <div class="md:pr-4">
                        <h1 class="text-lg sm:text-xl font-bold">Tafeltennisclub Westel - LK060</h1>
                        <p class="mt-2 text-sm text-gray-600 max-w-md">
                            Welkom bij Tafeltennisclub Westel! Of je nu een beginner bent of een ervaren speler, bij ons kan je vaardigheden ontwikkelen en genieten van een gezellige sfeer.
                        </p>
                        @if(auth()->guest())
                            <x-ttcw.form.button class="mt-4 w-full sm:w-auto" color="primary_filled" href="{{ route('register') }}">Account aanmaken</x-ttcw.form.button>
                        @endif
                    </div>
                    <img src="/assets/images/tafeltennis1.png" alt="Tafeltennis" class="w-full md:w-1/3 h-auto object-cover rounded-xl">
                </div>


                <!-- Google Maps section -->
                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
                    <h3 class="text-md font-semibold mb-2 border-l-4 border-primary ps-2"> Vind ons op google maps</h3>
                    <div class="space-y-1">
                        <p>Straat: Kalvariebergstraat 78</p>
                        <p>Dorp: Geel</p>
                        <p>Postcode: 2440</p>
                    </div>
                    <div class="mt-4 w-full overflow-hidden rounded-lg">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2517.7691817581433!2d4.985871115745184!3d51.16654647957996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c6b6b3e3f6e289%3A0x3c8e3f155b3c69e5!2sKalvariebergstraat%2078%2C%202440%20Geel!5e0!3m2!1snl!2sbe!4v1713973382601!5m2!1snl!2sbe"
                            width="100%"
                            height="250"
                            class="sm:h-[300px]"
                            style="border:0;"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

                <!-- Contact -->
                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
                    <h3 class="text-md font-semibold mb-3 sm:mb-4 border-l-4 border-primary ps-2">Neem contact met ons op</h3>
                    <div class="space-y-3">
                        <p class="flex flex-wrap items-center gap-2">
                            <x-heroicon-s-user class="w-5 h-5 text-gray-600 flex-shrink-0" />
                            <span class="font-semibold text-gray-600">Verantwoordelijke persoon:</span>
                            <span>Michael Croons - Interclubleider</span>
                        </p>
                        <p class="flex flex-wrap items-center gap-2">
                            <x-heroicon-s-phone class="w-5 h-5 text-gray-600 flex-shrink-0" />
                            <span class="font-semibold text-gray-600">Telefoonnummer:</span>
                            <a href="tel:+32468555011" class="hover:underline text-primary">+32 468 55 50 11</a>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    @endif

    {{--    Met account: ----------------------------------------------------------}}
    @auth
        @if(auth()->user()->type_id > 1)
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                @if(auth()->user()->type_id > 3)
                    <h1 class="text-xl sm:text-2xl font-bold mb-3">Snelle toegang</h1>
                    <!-- Dashboard tegels -->
                    @php
                        $cards = [
                            [
                                'title' => 'Inschrijvingen keuren',
                                'image' => 'betalingen.png',
                                'link' => '/admin/approval',
                                'visible' => '5'
                            ],
                            [
                                'title' => 'Lidmaatschap Beheren',
                                'image' => 'inschrijvingen.png',
                                'link' => '/admin/users',
                                'visible' => '6'
                            ],
                            [
                                'title' => 'Live Score Ingeven',
                                'image' => 'livescore.png',
                                'link' => '/admin/livescore',
                                'visible' => '4'
                            ],

                            [
                                'title' => 'Trainingen Inplannen',
                                'image' => 'planning.png',
                                'link' => '/trainer/training-inplannen',
                                'visible' => '3'
                            ],
                            [
                                'title' => 'Ploegopstellingen Beheren',
                                'image' => 'ploegopstelling.png',
                                'link' => '/trainer/selectie',
                                'visible' => '3'
                            ],
                            [
                                'title' => 'Tegenstanderdata Beheren',
                                'image' => 'competitie.png',
                                'link' => '/admin/tegenstander',
                                'visible' => '4'
                            ],
                        ];
                    @endphp


                    <div class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-6 mb-6 sm:mb-10">
                        @foreach($cards as $card)
                            @if(auth()->user()->type_id > $card['visible'])
                                <a href="{{ $card['link'] }}">
                                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg hover:scale-105 transition-transform duration-300 ease-in-out">
                                        <img src="/assets/images/{{ $card['image'] }}" alt="{{ $card['title'] }}" class="w-full h-24 sm:h-32 object-cover">
                                        <div class="p-3 sm:p-4 text-center font-semibold text-sm sm:text-base">{{ $card['title'] }}</div>
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
                <!-- Weekplanning -->
                <div class="overflow-x-auto">
                    @livewire('week-planning')
                </div>
            </div>
        @endif
    @endauth

</x-t-t-c-westel-layout>
