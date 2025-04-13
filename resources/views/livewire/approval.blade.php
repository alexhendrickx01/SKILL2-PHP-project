<div class="m-0 p-0 bg-gray-50 min-h-screen">
    <!-- Header Section -->
    <div class="bg-white">
        <div class="text-left p-6 bg-gray-100">
            <h1 class="text-3xl font-bold text-gray-800">Inschrijvingen Keuren</h1>
            <p class="text-gray-600 mt-2 mb-5">
                Gebruik deze pagina om inschrijvingen goed te keuren indien deze betaald is.
            </p>
            <x-ttcw.form.button class="mt-8 bg-red-600 hover:bg-red-800 text-white px-6 py-3 rounded-md shadow-md text-lg">
                Veranderingen Toepassen
            </x-ttcw.form.button>
        </div>
    </div>

    <!-- Main Content Section -->
    <div class="container mx-auto p-8 space-y-6">
        <h2 class="text-2xl font-bold text-center mb-8">Inschrijvingen</h2>

        <!-- Iterate over each season type -->
        @foreach ($seasonTypes as $seasonType)
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-700 mb-4">{{ $seasonType->name ?? 'Unknown Season Type' }}</h3>

                <!-- Iterate over user registrations -->
                @foreach ($userRegistrations->where('season_type_id', $seasonType->id) as $registration)
                    <div class="bg-white shadow-lg rounded-lg p-6 border border-gray-200 mb-6 flex items-center space-x-6 hover:shadow-xl transition-all">
                        <!-- User Info -->
                        <div class="flex items-center space-x-6">
                            <!-- User Icon -->
                            <div class="bg-gray-200 p-3 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z" />
                                </svg>
                            </div>
                            <!-- User Name & Season Year -->
                            <div>
                                <p class="font-semibold text-lg text-gray-800">{{ $registration->user->first_name }}</p>
                                <p class="text-gray-500 text-sm">{{ $registration->season->year }}</p>
                            </div>
                        </div>

                        <!-- Payment and Approval Toggles -->
                        <div class="flex items-center space-x-6 ml-auto">
                            <div class="flex items-center space-x-2">
                                <p class="text-gray-600">Betaald:</p>
                                <x-ttcw.form.toggle-switch color="custom" :checked="!is_null($registration->payment_date)"
                                                           wire:model="togglePayment({{ $registration->user_id }})" />
                            </div>
                            <div class="flex items-center space-x-2">
                                <p class="text-gray-600">Goedgekeurd:</p>
                                <x-ttcw.form.toggle-switch color="custom" :checked="!is_null($registration->approval_date)"
                                                           wire:click="toggleApproval({{ $registration->user_id }})" />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $userRegistrations->links() }}
        </div>
    </div>
</div>
