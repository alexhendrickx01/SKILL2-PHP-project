<div class="m-0 p-0 bg-white">

    <div class="bg-white min-h-screen">
        <div class="text-left p-6 bg-gray-100">
            <h1 class="text-2xl font-bold">Inschrijvingen Keuren</h1>
            <p class="text-gray-600 mt-2 mb-5">
                Gebruik deze pagina om inschrijvingen goed te keuren indien deze betaald is.
            </p>

            <x-ttcw.form.button class="mt-8 bg-red-500 hover:bg-red-700 ">
                Veranderingen Toepassen
            </x-ttcw.form.button>
        </div>
    </div>
    <div class="p-6 bg-gray-100 min-h-screen">
        <h2 class="text-3xl font-bold mb-4">Inschrijvingen Goedkeuren</h2>

        @foreach($registrations as $typeId => $registrationsGroup)
            <h3 class="text-xl font-semibold mt-6 mb-2">{{ $seasonTypes[$typeId] }}</h3>

            <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                    <tr class="bg-gray-200 text-left text-sm uppercase">
                        <th class="p-3">Naam</th>
                        <th class="p-3">Betaald</th>
                        <th class="p-3">Goedgekeurd</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($registrationsGroup as $registration)
                        <tr class="border-b">
                            <td class="p-3">{{ $registration->user->name }}</td>
                            <td class="p-3">
                                <x-ttcw.form.toggle-switch wire:click="togglePayment({{ $registration->user_id }}, {{ $registration->season_id }})"
                                                 :checked="!is_null($registration->payment_date)"/>
                            </td>
                            <td class="p-3">
                                <x-ttcw.form.toggle-switch wire:click="toggleApproval({{ $registration->user_id }}, {{ $registration->season_id }})"
                                                 :checked="!is_null($registration->approval_date)"/>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>

</div>
