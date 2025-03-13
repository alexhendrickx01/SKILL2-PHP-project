<div class="m-0 p-0 bg-white min-h-screen">

    <div class="bg-white">
        <div class="text-left p-6 bg-gray-100">
            <h1 class="text-2xl font-bold">Inschrijvingen Keuren</h1>
            <p class="text-gray-600 mt-2 mb-5">
                Gebruik deze pagina om inschrijvingen goed te keuren indien deze betaald is.
            </p>

            <x-ttcw.form.button class="mt-8 bg-red-500 hover:bg-red-700">
                Veranderingen Toepassen
            </x-ttcw.form.button>
        </div>
    </div>

    <div class="container mx-auto p-4">
        <h2 class="text-xl font-bold mb-4">Inschrijvingen - Goedkeuring</h2>

        @foreach ($seasonTypes as $seasonType)
            <div class="mb-6">
                <h3 class="font-bold text-lg mb-2">{{ $seasonType->name ?? 'Unknown Season Type' }}</h3>

                <!-- Card Container -->
                @foreach ($userRegistrations as $registration)
                    @if ($registration->season_type_id == $seasonType->id)
                        <div class="bg-white shadow-lg rounded-lg p-6 border border-gray-200 mb-4 flex items-center space-x-6">
                            <!-- User Name Section -->
                            <div class="flex-1">
                                <p class="font-semibold text-xl text-gray-800">{{ $registration->user->first_name }}</p>
                            </div>

                            <!-- Payment and Approval Toggles Section -->
                            <div class="flex items-center space-x-8">
                                <!-- Payment Toggle -->
                                <div class="flex items-center space-x-2">
                                    <p class="text-gray-600">Betaald:</p>
                                    <x-ttcw.form.toggle-switch color="custom" :checked="!is_null($registration->paymentDate)"
                                                               wire:model="togglePayment({{ $registration->user_id }})" />
                                </div>

                                <!-- Approval Toggle -->
                                <div class="flex items-center space-x-2">
                                    <p class="text-gray-600">Goedgekeurd:</p>
                                    <x-ttcw.form.toggle-switch color="custom"
                                                               :checked="!is_null($registration->approvalDate)"
                                                               wire:click="toggleApproval({{ $registration->user_id }})" />
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>

</div>
