{{-- Brent --}}
<div>
    <div class="flex flex-col gap-4 items-left px-16">
            <h1 class="font-bold text-3xl">Speeldag 1 (03/12-04/12)</h1>
            <div class="text-1xl">
                <p>Gebruik deze pagina om ploegopstellingen te genereren, handmatig toe te voegen, om ze te bewerken of te verwijderen.</p>
            </div>
            <div class="text-sm">
                @if(!$showTeamData)
                    {{-- button voor  Genereren ploegopstellingen  --}}
                    <x-ttcw.form.button color="primary_filled"
                                        wire:click="generateTeamArrangements">
                        Genereer ploegopstellingen
                    </x-ttcw.form.button>
                @else
                    {{-- button voor Slaag ploegopstellingen op --}}
                    <x-ttcw.form.button color="primary_filled"
                                        wire:click="saveTeamArrangements">
                        Slaag ploegopstellingen op
                    </x-ttcw.form.button>
                    {{-- button voor  annuleren --}}
                    <x-ttcw.form.button class="bg-white !text-gray-950 border border-x-secondary border-y-secondary hover:bg-cyan-300/10 mx-2"
                                        wire:click="cancelTeamArrangements">
                        Annuleren
                    </x-ttcw.form.button>
                @endif
            </div>
    </div>


    <!-- Grid for the tables -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-8">
        <!-- Ploeg A -->
        <div class="bg-gray-100 rounded-lg shadow-sm border border-gray-200">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-300">
                    <th class="text-left p-4 font-bold text-xl">Ploeg A</th>
                    <th class="text-center p-4 text-gray-700">TTC Westel</th>
                    <th class="text-right p-4">
                        @if($editingTeam === 'A')
                            {{-- Save button --}}
                            <button class="text-green-500" wire:click="saveTeamArrangements">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                            {{-- Cancel button --}}
                            <button class="text-red-500 ml-2" wire:click="stopManualEditing">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </button>
                        @elseif(!$showTeamData)
                            {{-- Edit button --}}
                            <button class="text-gray-500"
                                wire:click="manualTeamArrangements()">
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
                    @foreach($playersPloegA ?? [] as $player)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="text-left p-4">{{ $player->index }}</td>
                            <td class="text-left p-4">{{ $player->name }}</td>
                            <td class="text-right p-4 flex justify-end items-center">
                                <span class="mr-4">{{ $player->rank }}</span>
                                {{-- remove button --}}
                                <button class="text-red-500"
                                    wire:click="removePlayer()">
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


        <!-- Ploeg B -->
        <div class="bg-gray-100 rounded-lg shadow-sm border border-gray-200">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-300">
                    <th class="text-left p-4 font-bold text-xl">Ploeg B</th>
                    <th class="text-center p-4 text-gray-700">TTC Westel</th>
                    <th class="text-right p-4">
                        @if($editingTeam === 'B')
                            {{-- Save button --}}
                            <button class="text-green-500" wire:click="saveTeamArrangements">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                            {{-- Cancel button --}}
                            <button class="text-red-500 ml-2" wire:click="stopManualEditing">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </button>
                        @elseif(!$showTeamData)
                            {{-- Edit button --}}
                            <button class="text-gray-500"
                                    wire:click="manualTeamArrangements()">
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
                    @foreach($playersPloegB ?? [] as $player)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="text-left p-4">{{ $player->index }}</td>
                            <td class="text-left p-4">{{ $player->name }}</td>
                            <td class="text-right p-4 flex justify-end items-center">
                                <span class="mr-4">{{ $player->rank }}</span>
                                <button class="text-red-500"
                                        wire:click="removePlayer()">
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

        <!-- Ploeg C -->
        <div class="bg-gray-100 rounded-lg shadow-sm border border-gray-200">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-300">
                    <th class="text-left p-4 font-bold text-xl">Ploeg C</th>
                    <th class="text-center p-4 text-gray-700">TTC Westel</th>
                    <th class="text-right p-4">
                        @if($editingTeam === 'C')
                            {{-- Save button --}}
                            <button class="text-green-500" wire:click="saveTeamArrangements">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                            {{-- Cancel button --}}
                            <button class="text-red-500 ml-2" wire:click="stopManualEditing">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </button>
                        @elseif(!$showTeamData)
                            {{-- Edit button --}}
                            <button class="text-gray-500"
                                    wire:click="manualTeamArrangements()">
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
                    @foreach($playersPloegC ?? [] as $player)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="text-left p-4">{{ $player->index }}</td>
                            <td class="text-left p-4">{{ $player->name }}</td>
                            <td class="text-right p-4 flex justify-end items-center">
                                <span class="mr-4">{{ $player->rank }}</span>
                                <button class="text-red-500"
                                        wire:click="removePlayer()">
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

        <!-- Ploeg D -->
        <div class="bg-gray-100 rounded-lg shadow-sm border border-gray-200">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-300">
                    <th class="text-left p-4 font-bold text-xl">Ploeg D</th>
                    <th class="text-center p-4 text-gray-700">TTC Westel</th>
                    <th class="text-right p-4">
                        @if($editingTeam === 'D')
                            {{-- Save button --}}
                            <button class="text-green-500" wire:click="saveTeamArrangements">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                            {{-- Cancel button --}}
                            <button class="text-red-500 ml-2" wire:click="stopManualEditing">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </button>
                        @elseif(!$showTeamData)
                            {{-- Edit button --}}
                            <button class="text-gray-500"
                                    wire:click="manualTeamArrangements()">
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
                    @foreach($playersPloegD ?? [] as $player)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="text-left p-4">{{ $player->index }}</td>
                            <td class="text-left p-4">{{ $player->name }}</td>
                            <td class="text-right p-4 flex justify-end items-center">
                                <span class="mr-4">{{ $player->rank }}</span>
                                <button class="text-red-500"
                                        wire:click="removePlayer()">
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

        <!-- Ploeg E  -->
        <div class="bg-gray-100 rounded-lg shadow-sm border border-gray-200">
            <table class="w-full">
                <thead>
                <tr class="border-b border-gray-300">
                    <th class="text-left p-4 font-bold text-xl">Ploeg E</th>
                    <th class="text-center p-4 text-gray-700">TTC Westel</th>
                    <th class="text-right p-4">
                        @if($editingTeam === 'E')
                            {{-- Save button --}}
                            <button class="text-green-500" wire:click="saveTeamArrangements">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                            {{-- Cancel button --}}
                            <button class="text-red-500 ml-2" wire:click="stopManualEditing">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </button>
                        @elseif(!$showTeamData)
                            {{-- Edit button --}}
                            <button class="text-gray-500"
                                    wire:click="manualTeamArrangements()">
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
                    @foreach($playersPloegE ?? [] as $player)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="text-left p-4">{{ $player->index }}</td>
                            <td class="text-left p-4">{{ $player->name }}</td>
                            <td class="text-right p-4 flex justify-end items-center">
                                <span class="mr-4">{{ $player->rank }}</span>
                                <button class="text-red-500"
                                        wire:click="removePlayer()">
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
    </div>
</div>
