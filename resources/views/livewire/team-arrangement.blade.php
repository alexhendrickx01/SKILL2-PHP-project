{{-- Brent --}}
<div>
    <div class="flex flex-col gap-4 items-left px-16">
        <h1 class="font-bold text-3xl">Speeldag 1 {{ \Carbon\Carbon::parse($date)->format('d/m') }}</h1>
        <div class="text-1xl">
            <p>Gebruik deze pagina om ploegopstellingen te genereren, handmatig toe te voegen, om ze te bewerken of te verwijderen.</p>
        </div>
        <div class="text-sm">
            @if(!$showTeamData)
                {{-- button voor  Genereren ploegopstellingen  --}}
                <x-ttcw.form.button color="primary_filled"
                                    wire:click="generateTeams">
                    Genereer ploegopstellingen
                </x-ttcw.form.button>
            @else
                {{-- button voor Slaag ploegopstellingen op --}}
                <x-ttcw.form.button color="primary_filled"
                                    wire:click="saveTeams">
                    Slaag ploegopstellingen op
                </x-ttcw.form.button>
                {{-- button voor  annuleren --}}
                <x-ttcw.form.button class="bg-white !text-gray-950 border border-x-secondary border-y-secondary hover:bg-cyan-300/10 mx-2"
                                    wire:click="cancelTeams">
                    Annuleren
                </x-ttcw.form.button>
            @endif
        </div>
    </div>

    <!-- Dynamic Grid for the tables -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-8">
        {{-- maakt een table voor elke ploeg --}}
        @foreach($teams as $team)
            <div class="bg-gray-100 rounded-lg shadow-sm border border-gray-200">
                <table class="w-full">
                    <thead>
                    <tr class="border-b border-gray-300">
                        <th class="text-left p-4 font-bold text-xl">Ploeg {{ $team->name }}</th>
                        <th class="text-center p-4 text-gray-700">TTC Westel</th>
                        <th class="text-right p-4">
                            @if($editingTeam === $team->id)
                                <button class="text-green-500" wire:click="stopManualEditing">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                                <button class="text-red-500" wire:click="stopManualEditing">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @elseif(!$showTeamData)
                                <button class="text-gray-500" wire:click="manualTeamArrangements({{ $team->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                            @endif
                        </th>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="text-left p-4 font-semibold">Index</th>
                        <th class="text-left p-4 font-semibold">Naam speler</th>
                        <th class="text-right p-4 font-semibold">Klassement</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if($showTeamData)
                        @if(isset($teamPlayers[$team->id]) && count($teamPlayers[$team->id]) > 0)
                            @foreach($teamPlayers[$team->id] as $player)
                                <tr class="border-t border-gray-200 hover:bg-gray-50">
                                    <td class="text-left p-4">{{ $player['index'] }}</td>
                                    <td class="text-left p-4">{{ $player['name'] }}</td>
                                    <td class="text-right p-4 flex justify-end items-center">
                                        <span class="mr-4">{{ $player['ranking'] }}</span>
                                        <button class="text-red-500" wire:click="removePlayer({{ $player['id'] ?? '' }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="text-center p-4 text-gray-500">
                                    Geen spelers toegewezen aan deze ploeg.
                                </td>
                            </tr>
                        @endif
                    @else
                        <tr>
                            <td colspan="3" class="text-center p-4 text-gray-500">
                                Klik op "Genereer ploegopstellingen" om spelers te genereren of op
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                om manueel spelers toe te voegen.
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</div>
