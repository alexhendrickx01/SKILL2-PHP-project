<div class="m-0 p-0 bg-white min-h-screen">
    <div class="bg-white">
        <div class="text-left p-6 bg-gray-100">
            <h1 class="text-2xl font-bold">Inschrijvingen Keuren</h1>
            <p class="text-gray-600 mt-2 mb-5">
                Gebruik deze pagina om inschrijvingen goed te keuren indien deze betaald is.
            </p>
            <x-ttcw.form.button class="mt-8 bg-red-500 hover:bg-red-700 text-white px-4 py-2 rounded">
                Veranderingen Toepassen
            </x-ttcw.form.button>
        </div>
    </div>

    <div class="container mx-auto p-4">
        <h2 class="text-xl font-bold text-center mb-6">Inschrijvingen</h2>

        @foreach ($seasonTypes as $seasonType)
            <div class="mb-6">
                <h3 class="font-bold text-lg mb-2">{{ $seasonType->name ?? 'Unknown Season Type' }}</h3>

                @foreach ($userRegistrations as $registration)
                    @if ($registration->season_type_id == $seasonType->id)
                        <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200 mb-4 flex items-center">
                            <div class="flex items-center space-x-4 flex-1">
                                <!-- User Icon -->
                                <div class="bg-gray-200 p-2 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-600" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z" />
                                    </svg>
                                </div>
                                <!-- User Name & Role -->
                                <div>
                                    <p class="font-semibold text-lg text-gray-800">{{ $registration->user->first_name }}</p>
                                    <p class="text-gray-500 text-sm">{{ $registration->season->year }}</p>
                                </div>
                            </div>

                            <!-- Membership Type & Fee -->
                            <div class="text-gray-700 text-sm">
                                <p>{{ $registration->seasonType->name }}</p>
                                <p class="font-bold">&euro;{{ $registration->seasonType->fee }}</p>
                            </div>

                            <!-- Payment and Approval Toggles -->
                            <div class="flex items-center space-x-8">
                                <div class="flex items-center space-x-2">
                                    <p class="text-gray-600">Betaald:</p>
                                    <x-ttcw.form.toggle-switch color="custom" :checked="!is_null($registration->paymentDate)"
                                                               wire:model="togglePayment({{ $registration->user_id }})" />
                                </div>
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
