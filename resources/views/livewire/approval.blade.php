<div class="m-0 p-0 bg-gray-50 min-h-screen">
    {{-- Youssouf Nait Salah - r1011105 --}}
    @php
        $showModal = $showModal ?? false;
    @endphp
        <!-- Header Section -->
    <div class="bg-white">
        <div class="text-left p-6 bg-gray-100">
            <h1 class="text-3xl font-bold text-gray-800">Inschrijvingen Keuren</h1>
            <p class="text-gray-600 mt-2 mb-5">
                Gebruik deze pagina om inschrijvingen en betalingen goed te keuren voor het huidige seizoen.
            </p>
            <x-ttcw.form.button
                class="mt-8 bg-red-600 hover:bg-red-800 text-white px-6 py-3 rounded-md shadow-md text-lg"
                wire:click="$set('showModal', true)"
                :disabled="empty($changes)">
                Veranderingen Toepassen
            </x-ttcw.form.button>

            <!-- Modal -->
            @if($showModal)
                <div class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-3xl">
                        <h2 class="text-2xl font-bold mb-4">Toegepaste veranderingen</h2>

                        <div class="space-y-6">
                            @foreach ($changes as $userId => $change)
                                @if(isset($change['payment']))
                                    <div class="border p-4 rounded bg-gray-100">
                                        <p class="text-lg font-semibold">{{ $change['payment']['name'] }}</p>
                                        <p class="text-sm text-gray-600">{{ $change['payment']['season'] }}</p>
                                        <div class="flex items-center justify-between mt-2">
                                            <span>Betaald:</span>
                                            <x-ttcw.form.toggle-switch color="custom" :checked="$change['payment']['new']" disabled />
                                        </div>
                                    </div>
                                @endif

                                @if(isset($change['approval']))
                                    <div class="border p-4 rounded bg-gray-100">
                                        <p class="text-lg font-semibold">{{ $change['approval']['name'] }}</p>
                                        <p class="text-sm text-gray-600">{{ $change['approval']['season'] }}</p>
                                        <div class="flex items-center justify-between mt-2">
                                            <span>Goedgekeurd:</span>
                                            <x-ttcw.form.toggle-switch color="custom" :checked="$change['approval']['new']" disabled />
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="flex justify-end mt-6 space-x-4">
                            <x-ttcw.form.button class="bg-red-600 hover:bg-red-800 text-white px-6 py-3 rounded-md"
                                                wire:click="submitChanges">Wijzigingen indienen</x-ttcw.form.button>
                            <x-ttcw.form.button class="bg-gray-300 hover:bg-gray-400 text-black px-6 py-3 rounded-md"
                                                wire:click="$set('showModal', false)">Annuleren</x-ttcw.form.button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="container mx-auto p-8 space-y-6">
        <h2 class="text-2xl font-bold text-center mb-8">Inschrijvingen</h2>

        @foreach ($seasonTypes as $seasonType)
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-700 mb-4">{{ $seasonType->name ?? 'Unknown Season Type' }}</h3>

                @php
                    $registrationData = $paginatedRegistrations[$seasonType->id] ?? ['data' => collect(), 'total' => 0];
                    $registrationsForType = $registrationData['data'];
                    $totalRegistrations = $registrationData['total'];
                    $currentPage = $registrationData['currentPage'] ?? 1;
                    $totalPages = $registrationData['totalPages'] ?? 1;
                    $hasMore = $registrationData['hasMore'] ?? false;
                    $hasPrevious = $registrationData['hasPrevious'] ?? false;
                @endphp

                @if ($totalRegistrations == 0)
                    <div class="flex items-center space-x-3 bg-gray-100 border border-gray-300 rounded-lg p-4 text-gray-700 shadow-sm">
                        <x-heroicon-o-information-circle class="w-6 h-6 text-blue-500" />
                        <span class="text-base">Er zijn geen leden voor dit seizoens type.</span>
                    </div>
                @else
                    <!-- Display current registrations -->
                    @foreach ($registrationsForType as $registration)
                        <div class="bg-white shadow-lg rounded-lg p-6 border border-gray-200 mb-6 flex items-center justify-between hover:shadow-xl transition-all">
                            <!-- User Info -->
                            <div class="flex items-center space-x-6">
                                <div class="bg-gray-200 p-3 rounded-full">
                                    <x-heroicon-s-user class="h-12 w-12 text-gray-600" />
                                </div>
                                <div>
                                    <p class="font-semibold text-lg text-gray-800">{{ $registration->user->first_name }}</p>
                                    <p class="text-gray-500 text-sm">{{ $registration->season->year }}</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-6 ml-auto">
                                <p class="text-gray-600 text-center">Prijs: €{{ $prices[$registration->season_type_id]->price ?? '€?' }}</p>

                                <div class="flex items-center space-x-2">
                                    <p class="text-gray-600">Betaald:</p>
                                    <x-ttcw.form.toggle-switch color="custom" :checked="!is_null($registration->payment_date)"
                                                               wire:click="togglePayment({{ $registration->user_id }})" />
                                </div>
                                <div class="flex items-center space-x-2">
                                    <p class="text-gray-600">Goedgekeurd:</p>
                                    <x-ttcw.form.toggle-switch color="custom" :checked="!is_null($registration->approval_date)"
                                                               wire:click="toggleApproval({{ $registration->user_id }})" />
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination for this season type -->
                    <!-- Pagination for this season type -->
                    @if ($totalPages > 1)
                        <div class="flex justify-between items-center mt-6 p-5 bg-white border border-gray-200 rounded-lg shadow-sm">
                            <div class="flex items-center space-x-2">
                                <span class="text-sm font-medium text-gray-700">
                                    Pagina {{ $currentPage }} van {{ $totalPages }}
                                </span>
                                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                                    {{ $totalRegistrations }} totaal
                                </span>
                            </div>
                            <div class="flex items-center space-x-3">
                                @if ($hasPrevious)
                                    <x-ttcw.form.button
                                        color="secondary"
                                        class="flex items-center space-x-2 px-4 py-2 text-sm font-medium"
                                        wire:click="loadPrevious({{ $seasonType->id }})">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        <span>Vorige</span>
                                    </x-ttcw.form.button>
                                @endif

                                @if ($hasMore)
                                    <x-ttcw.form.button
                                        color="primary_filled"
                                        class="flex items-center space-x-2 px-4 py-2 text-sm font-medium"
                                        wire:click="loadMore({{ $seasonType->id }})">
                                        <span>Volgende</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </x-ttcw.form.button>
                                @endif
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        @endforeach
    </div>
</div>
