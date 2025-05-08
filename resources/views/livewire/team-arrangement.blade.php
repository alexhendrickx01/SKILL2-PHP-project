{{-- Brent --}}
<div>
    <div class="flex flex-col gap-4 items-left px-16">
        <h1 class="font-bold text-3xl">Speeldag {{ $play_week_id }}

            @if($has_matches_saturday && $has_matches_sunday)
                ({{ \Carbon\Carbon::parse($date)->format('d/m') }}-{{ \Carbon\Carbon::parse($date)->addDay()->format('d/m') }})
            @elseif($has_matches_saturday)
                )
            @elseif($has_matches_sunday)
                {{ \Carbon\Carbon::parse($date)->addDay()->format('d/m') }}
                )
            @endif


        </h1>
        <p class="text-1xl">Gebruik deze pagina om ploegopstellingen te genereren, handmatig toe te voegen, om ze te bewerken of te verwijderen.</p>
        <div class="text-sm">
            @if(!$showTeamData)
                {{-- Button voor Genereren ploegopstellingen  --}}
                <x-ttcw.form.button
                    color="primary_filled"
                    wire:click="generateTeams"
                     :disabled="$isManualEditMode"> {{-- disable does not work --}}
                    Genereer ploegopstellingen
                </x-ttcw.form.button>
            @else
                {{-- button voor Opslaag ploegopstellingen  --}}
                <x-ttcw.form.button color="primary_filled" wire:click="openSaveModal">
                    Slaag ploegopstellingen op
                </x-ttcw.form.button>
                {{-- button voor  annuleren --}}
                <x-ttcw.form.button class="bg-white !text-secondary border border-x-secondary border-y-secondary hover:bg-secondary/10 mx-2" wire:click="cancelTeams">
                    Annuleren
                </x-ttcw.form.button>
            @endif
        </div>
    </div>

    <!-- Dynamic Grid for Teams -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-8">
        {{-- maakt een table voor elke Team --}}
        @foreach($teams as $team)
            <div class="bg-gray-100 rounded-lg shadow-sm border border-gray-200">
                <table class="w-full">
                    <thead>
                    <tr class="border-b border-gray-300">
                        <th class="text-left p-4 font-bold text-xl">Ploeg {{ $team->name }}</th>
                        <th class="text-center p-4 text-gray-700">TTC Westel</th>
                        <th class="text-right p-4">
                            {{-- Manual Mode --}}
                            @if($editTeam === $team->id && !$isViewingSavedSelection)
                                {{-- save button --}}
                                    <button class="text-green-500" wire:click="openSaveModal">
                                        <x-bi-floppy class="h-8 w-5" />
                                    </button>
                                {{-- cancel button --}}
                                <button class="text-red-500" wire:click="stopManualEdit">
                                    <x-bi-x class="h-9 w-9" />
                                </button>
                            @elseif(!$showTeamData && !$isViewingSavedSelection)
                                {{--show Edit button when Teams are empty--}}
                                {{-- Edit button --}}
                                <button class="text-gray-500" wire:click="manualTeamArrangements({{ $team->id }})">
                                    <x-bi-pencil class="h-6 w-6" />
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
                    {{-- show Team Data --}}
                    @if(($showTeamData))
                        {{-- show players in team --}}
                        {{-- Loop through existing players --}}
                        @forelse($teamPlayers[$team->id] ?? [] as $player)
                            <tr class="border-t border-gray-200 hover:bg-gray-50">
                                <td class="text-left p-4">{{ $player['index'] }}</td>
                                <td class="text-left p-4">{{ $player['name'] }}</td>
                                <td class="text-right p-4 flex justify-end items-center">
                                    <span class="mr-4">{{ $player['ranking'] }}</span>
                                    {{-- Remove player from Team --}}
                                    @if(!$isViewingSavedSelection)
                                        <button class="text-red-500" wire:click="removePlayer({{ $team->id }}, {{ $loop->index }})">
                                            <x-bi-x class="h-8 w-8" />
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center p-4 text-gray-500">Geen spelers toegewezen aan deze ploeg.</td>
                            </tr>
                        @endforelse
                        {{-- Add button if in manual edit mode --}}
                        @if(!$isViewingSavedSelection && count($teamPlayers[$team->id] ?? []) < 4)
                            <tr class="border-t border-gray-200 hover:bg-gray-50">
                                <td colspan="3" class="text-center p-4">
                                    <button class="text-gray-500" wire:click="openModal({{ $team->id }})">
                                        <x-bi-plus class="h-8 w-8" />
                                    </button>
                                </td>
                            </tr>
                        @endif
                    @else {{-- check  if manual  edit mode is Active --}}
                    @if(!$isManualEditMode && $editTeam == $team->id)
                        @forelse($teamPlayers[$team->id] ?? [] as $player)
                            <tr class="border-t border-gray-200 hover:bg-gray-50">
                                <td class="text-left p-4">{{ $player['index'] }}</td>
                                <td class="text-left p-4">{{ $player['name'] }}</td>
                                <td class="text-right p-4 flex justify-end items-center">
                                    <span class="mr-4">{{ $player['ranking'] }}</span>
                                    {{-- Remove player from Team --}}
                                    @if(!$isViewingSavedSelection)
                                        <button class="text-red-500" wire:click="removePlayer({{ $team->id }}, {{ $loop->index }})">
                                            <x-bi-x class="h-8 w-8" />
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center p-4 text-gray-500">Geen spelers toegewezen aan deze ploeg.</td>
                            </tr>
                        @endforelse
                        {{-- Show add button when in manual edit mode for this specific team --}}
                        @if(!$isViewingSavedSelection && count($teamPlayers[$team->id] ?? []) < 4)
                            <tr class="border-t border-gray-200 hover:bg-gray-50">
                                <td colspan="3" class="text-center p-4">
                                    <button class="text-gray-500" wire:click="openModal({{ $team->id }})">
                                        <x-bi-plus class="h-8 w-8" />
                                    </button>
                                </td>
                            </tr>
                        @endif
                    @else
                         {{-- text input --}}
                        <tr>
                            <td colspan="3" class="text-center p-4 text-gray-500">
                                Klik op "Genereer ploegopstellingen" om spelers te genereren of op
                                <x-bi-pencil class="h-4 w-4 inline"/>
                                om manueel spelers toe te voegen.
                            </td>
                        </tr>
                    @endif
                    @endif
                    </tbody>

                </table>
            </div>
        @endforeach
    </div>

    <!--  Modals -->
    @if($showModal || $showSaveModal)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
            @if($showModal)
                <div class="bg-white rounded-lg shadow-lg p-6 w-2/3 max-h-3/4 overflow-y-auto">
                    <h2 class="text-2xl font-bold mb-4">Selecteer spelers voor ploeg {{ $currentTeamName }}</h2>
                    <div class="overflow-y-auto max-h-96">
                        @forelse($availablePlayers as $player)
                            <div class="bg-gray-100 p-4 mb-2 rounded-md flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <span class="text-lg">{{ $player['index'] }}</span>
                                    <span class="text-lg">{{ $player['name'] }}</span>
                                    <span class="text-lg">{{ $player['ranking'] }}</span>
                                </div>
                                <input type="checkbox" wire:click="addPlayer({{ $player['id'] }})" class="h-5 w-5">
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Geen beschikbare spelers gevonden</p>
                        @endforelse
                    </div>
                    <div class="flex justify-between mt-4">
                        <x-ttcw.form.button wire:click="saveSelectedPlayers" color="primary_filled" class="w-1/2">
                            Spelers opslaan
                        </x-ttcw.form.button>
                        <x-ttcw.form.button wire:click="closeAddPlayerModal" class="w-1/2 bg-white !text-secondary border border-x-secondary border-y-secondary hover:bg-secondary/10 mx-2">
                            Annuleren
                        </x-ttcw.form.button>
                    </div>
                </div>
            @endif

                @if($showSaveModal)
                    <div class="bg-white rounded-lg shadow-lg p-6 w-2/3">
                        <h2 class="text-2xl font-bold mb-4 text-center">Slaag ploegopstellingen op</h2>
                        <div class="flex justify-between mt-4">
                            <x-ttcw.form.button wire:click="saveTeams" color="primary_filled" class="w-1/2">
                                Opslaan
                            </x-ttcw.form.button>
                            <x-ttcw.form.button wire:click="closeSaveModal" class="w-1/2 bg-white !text-secondary border border-x-secondary border-y-secondary hover:bg-secondary/10 mx-2">
                                Annuleren
                            </x-ttcw.form.button>
                        </div>
                    </div>
                @endif
        </div>
    @endif
</div>
