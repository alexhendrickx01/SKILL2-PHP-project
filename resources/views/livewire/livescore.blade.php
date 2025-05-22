{{--Asan Yousoupov r0915550--}}
<div class="text-center py-5 my-5">
    <h2 class="mb-3 text-xl text-gray-700">
        Vandaag is het&nbsp;
        <span class="font-bold text-error text-2xl">{{ $today }}</span>
    </h2>

    {{-- kalender --}}
    <div class="text-center mt-6 w-fit mx-auto">
        <div class="flex items-center justify-between text-sm font-semibold mb-2">
            <button wire:click="previousMonth" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">&lt;</button>
            <span>{{ \Carbon\Carbon::create($currentYear, $currentMonth)->translatedFormat('F Y') }}</span>
            <button wire:click="nextMonth" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">&gt;</button>
        </div>
        <div class="grid grid-cols-7 gap-1 text-xs">
            @foreach(['Ma', 'Di', 'Wo', 'Do', 'Vr', 'Za', 'Zo'] as $day)
                <div class="font-bold">{{ $day }}</div>
            @endforeach
            @foreach($daysInMonth as $day)
                @php $date = $day->toDateString(); @endphp
                <div
                    wire:click="selectDate('{{ $date }}')"
                    class="cursor-pointer p-1 rounded text-[10px] text-center border
                    {{ $selectedDate === $date ? 'bg-error text-white' : '' }}
                    {{ isset($matchesByDate[$date]) ? 'text-error font-bold' : '' }}">
                    {{ $day->format('j') }}
                </div>
            @endforeach
        </div>
    </div>

    {{-- aankomende match --}}
    <span class="block mt-5 mb-3 font-bold">Aankomende match{{ $nextMatch->count() > 1 ? 'es' : '' }}:</span>
    @if($nextMatch->isNotEmpty())
        <div class="flex flex-wrap justify-center items-center gap-4">
            @foreach($nextMatch as $match)
                <div class="p-3 shadow-md rounded-xl bg-white pb-5 mb-5 w-full max-w-xs text-center">
                    <div class="font-bold">
                        @if($match->home == 1)
                            TTC Westel - {{ $match->opponent?->name }}
                        @else
                            {{ $match->opponent?->name }} - TTC Westel
                        @endif
                    </div>
                    <div class="text-gray-700 text-sm mt-2">
                        <p><strong>Ploeg:</strong> {{ $match->team?->name }}</p>
                        <p>
                            <strong>Speeldag:</strong> {{ \Carbon\Carbon::parse($match->play_day)->translatedFormat('l d/m/Y') }}
                        </p>
                        <p>
                            <strong>Startuur:</strong> {{ \Carbon\Carbon::parse($match->play_hour)->translatedFormat('H:i') }}
                        </p>
                    </div>
                    @if($match->home == 1)
                        <x-button wire:click="openModal({{ $match->play_week_id }}, {{ $match->team_id }})"
                                  class="mt-3 px-3 py-1 !bg-error">Bekijk
                        </x-button>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="p-3 pb-5 mb-5">Er is momenteel geen volgende wedstrijd gepland vanaf deze dag.</p>
    @endif

    {{--    modal--}}
    @if($showModal && $selectedMatch)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white p-6 rounded shadow-lg relative">
                <button wire:click="closeModal" class="absolute top-2 right-2 text-gray-500 hover:text-black">×</button>
                <div class="font-bold text-xl">
                    TTC Westel - Ploeg {{ $selectedMatch->team?->name }}
                    <hr class="border-t border-gray-300 my-4"/>
                </div>
                @if($modalView === 'info')
                    <div>
                        <p class="font-bold text-start">Speelweek {{ $selectedMatch->play_week_id }}</p>
                        <div class="text-start">
                            <span><strong>Dag & Uur: </strong>{{ \Carbon\Carbon::parse($selectedMatch->play_day)->translatedFormat('l d/m/Y') }}</span>
                            <span> - {{ \Carbon\Carbon::parse($selectedMatch->play_hour)->translatedFormat('H:i') }}</span>
                        </div>
                        <p class="text-start"><strong>Tegenstander:</strong> {{ $selectedMatch->opponent?->name }}</p>
                        <hr class="border-t border-gray-300 my-4"/>
                        <div class="mb-4">
                            <table>
                                <colgroup>
                                    <col class="w-1/4">
                                    <col class="w-1/2">
                                    <col class="w-1/4">
                                </colgroup>
                                <thead>
                                <tr>
                                    <th>Index</th>
                                    <th>Speler</th>
                                    <th>Klassement</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($selectedPlayers as $selection)
                                    @php
                                        $user = $selection->user;
                                        $seasonRegistration = $user?->seasonRegistration?->first();
                                        $ranking = $seasonRegistration?->ranking;
                                    @endphp
                                    <tr>
                                        <td>{{ $ranking?->player_index ?? 'No Index' }}</td>
                                        <td>{{ $user?->first_name }} {{ $user?->last_name }}</td>
                                        <td>{{ $ranking?->name ?? 'No Ranking' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <x-button wire:click="$set('modalView', 'view')"
                              class="mt-3 mx-1 px-3 py-1 !bg-error">Live score bekijken
                    </x-button>
                    <x-button wire:click="$set('modalView', 'input')"
                              class="mt-3 mx-1 px-3 py-1 !bg-white !text-error !border-2 !border-error hover:!bg-error hover:!text-white">
                        Live score ingeven
                    </x-button>
                @endif
                {{--scores bekijken--}}
                @if($modalView === 'view')
                    <table>
                        <thead>
                        <tr class="text-gray-700 uppercase text-sm">
                            <th class="w-1/3"></th>
                            <th class="py-3 text-center w-1/6">Thuis</th>
                            <th class="py-3 text-center w-1/6">Uit</th>
                            <th class="w-1/3"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($selectedPlayers as $selection)
                            @php
                                $user = $selection->user;
                                $score = $scores[$selection->id] ?? null;
                                $opponentId = $opponentMap[$selection->id] ?? null;
                                $opponent = collect($this->opponentPlayers)->firstWhere('id', $opponentId);
                                $homeScore = $score['home'] ?? null;
                                $awayScore = $score['away'] ?? null;
                            @endphp
                            <tr>
                                <td class="py-3">
                                    {{ $user?->first_name }} {{ $user?->last_name }}
                                </td>
                                <td class="py-3 px-6 font-semibold @if($homeScore !== null && $awayScore !== null && $homeScore > $awayScore) text-error @endif">
                                    {{ $homeScore ?? '-' }}
                                </td>
                                <td class="py-3 px-6 font-semibold @if($awayScore !== null && $homeScore !== null && $awayScore > $homeScore) text-error @endif">
                                    {{ $awayScore ?? '-' }}
                                </td>
                                <td class="py-3">
                                    {{ $opponent?->first_name }} {{ $opponent?->last_name }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <x-button wire:click="$set('modalView', 'info')" class="m-3 px-3 py-1 bg-gray-200 rounded">Terug
                    </x-button>
                @endif
                @if($modalView === 'input')
                    {{-- scores ingeven --}}
                    <div class="max-h-[70vh] overflow-y-auto space-y-4">
                        <form wire:submit.prevent="saveScores">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($selectedPlayers as $player)
                                    <div class="border p-3 rounded shadow-sm">
                                        <label class="block text-sm font-semibold mb-1">
                                            {{ $player->user->first_name }} {{ $player->user->last_name }}
                                        </label>

                                        <div class="mb-1">
                                            <p class="m-1 text-xs text-gray-500">Tegenstander (kies of typ)</p>
                                            <select wire:model="opponentMap.{{ $player->id }}"
                                                    class="w-full border rounded px-2 py-1 mb-1">
                                                <option value="">Selecteer bestaande</option>
                                                @foreach($opponentPlayers as $opponent)
                                                    <option value="{{ $opponent->id }}">
                                                        {{ $opponent->first_name }} {{ $opponent->last_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="flex gap-2">
                                                <x-input type="text"
                                                         wire:model.defer="newOpponentsFirst.{{ $player->id }}"
                                                         placeholder="Voornaam"
                                                         class="w-1/2 border rounded px-2 py-1 text-sm"/>
                                                <x-input type="text"
                                                         wire:model.defer="newOpponentsLast.{{ $player->id }}"
                                                         placeholder="Achternaam"
                                                         class="w-1/2 border rounded px-2 py-1 text-sm"/>
                                            </div>
                                        </div>
                                        <p class="m-1 text-xs text-gray-500">Score (Thuis - Uit)</p>
                                        <div class="flex gap-2 mt-2">
                                            <x-input type="number" min="0" placeholder="Thuis score"
                                                     wire:model.defer="scores.{{ $player->id }}.home"
                                                     class="w-1/2 border rounded px-2 py-1"/>
                                            <x-input type="number" min="0" placeholder="Uit score"
                                                     wire:model.defer="scores.{{ $player->id }}.away"
                                                     class="w-1/2 border rounded px-2 py-1"/>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </form>
                    </div>
                    <div class="flex justify-between mt-4">
                        <x-button wire:click="cancelSave" class="">
                            Terug
                        </x-button>
                        <x-button wire:click="saveScores" class="!bg-error">
                            Opslaan
                        </x-button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
