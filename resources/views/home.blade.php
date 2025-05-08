<x-t-t-c-westel-layout>
    <x-slot name="description">Welkom bij Tafeltennisclub Westel! Of je nu een beginner bent of een ervaren speler, bij ons kun je je vaardigheden ontwikkelen en genieten van een gezellige sfeer. Doe mee met onze trainingen en beleef de sport van tafeltennis!</x-slot>
{{--    <x-slot name="title">Tafeltennisclub Westel - LK060</x-slot>--}}


{{--    Zonder account: ----------------------------------------------------------}}
    @if(auth()->guest() || in_array(auth()->user()->type_id, [1, 2]))
        <div class="bg-gray-100 font-sans">
        <div class="max-w-5xl mx-auto p-6 space-y-10">
            <!-- Hero section -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-xl font-bold">Tafeltennisclub Westel - LK060</h1>
                    <p class="mt-2 text-sm text-gray-600 max-w-md">
                        Welkom bij Tafeltennisclub Westel! Of je nu een beginner bent of een ervaren speler, bij ons kan je vaardigheden ontwikkelen en genieten van een gezellige sfeer.
                    </p>
                    @if(auth()->guest())
                    <x-ttcw.form.button class="mt-4" color="primary_filled" href="{{ route('register') }}">Account aanmaken</x-ttcw.form.button>
                    @endif
                </div>
                <img src="/assets/images/tafeltennis1.png" alt="Tafeltennis" class="w-1/3 object-cover rounded-xl">
            </div>


            <!-- Google Maps section -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-md font-semibold mb-2 border-l-4 border-primary ps-2"> Vind ons op google maps</h3>
                <p>Straat: Kalvariebergstraat 78</p>
                <p>Dorp: Geel</p>
                <p>Postcode: 2440</p>
                <div class="mt-4">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2517.7691817581433!2d4.985871115745184!3d51.16654647957996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c6b6b3e3f6e289%3A0x3c8e3f155b3c69e5!2sKalvariebergstraat%2078%2C%202440%20Geel!5e0!3m2!1snl!2sbe!4v1713973382601!5m2!1snl!2sbe"
                        width="100%"
                        height="300"
                        style="border:0;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Contact -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-md font-semibold mb-4 border-l-4 border-primary ps-2">Neem contact met ons op</h3>
                <p class="flex items-center space-x-2 mb-2">
                    <x-heroicon-s-user class="w-5 h-5 text-gray-600" />
                    <span><span class="font-semibold text-gray-600">Verantwoordelijke persoon:</span> Michael Croons - Interclubleider</span>
                </p>
                <p class="flex items-center space-x-2">
                    <x-heroicon-s-phone class="w-5 h-5 text-gray-600" />
                    <span><span class="font-semibold text-gray-600">Telefoonnummer:</span> <a href="tel:+32468555011" class="hover:underline text-primary">+32 468 55 50 11</a></span>
                </p>
            </div>

        </div>
        </div>
    @endif

{{--    Met account: ----------------------------------------------------------}}
    @auth
        @if(auth()->user()->type_id > 1)
            <div class="max-w-5xl mx-auto px-6">
                @if(auth()->user()->type_id > 3)
                <h1 class="text-2xl font-bold mb-3">Snelle toegang</h1>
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
                            'link' => '/livescore',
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
                            'link' => '/competitie',
                            'visible' => '3'
                        ],
                    ];
                @endphp


                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-10">
                    @foreach($cards as $card)
                        @if(auth()->user()->type_id > $card['visible'])
                        <a href="{{ $card['link'] }}">
                            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg hover:scale-105 transition-transform duration-300 ease-in-out">
                                <img src="/assets/images/{{ $card['image'] }}" alt="{{ $card['title'] }}" class="w-full h-32 object-cover">
                                <div class="p-4 text-center font-semibold">{{ $card['title'] }}</div>
                            </div>
                        </a>
                        @endif
                    @endforeach
                </div>
                @endif
                <!-- Weekplanning -->
                @livewire('week-planning')

            </div>
        @endif
    @endauth

</x-t-t-c-westel-layout>
