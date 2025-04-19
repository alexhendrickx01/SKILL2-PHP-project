@php use Illuminate\Support\Carbon; @endphp
<div x-data="{ showForm: false }" class="flex flex-col gap-4 w-full max-w-4xl mx-auto">
    <!-- Knoppen om te wisselen -->
    <div class="flex justify-between">
        <x-button class="bg-primary mb-3" x-show="!showForm" x-on:click="showForm = true">Aanwezigheid indienen</x-button>
        <x-button class="bg-secondary mb-3" x-show="showForm" x-on:click="showForm = false">Aanwezigheid overzicht</x-button>
    </div>

    <!-- Overzicht van wedstrijden -->
    <div x-show="!showForm" class="bg-gray-400 rounded-2xl p-3 overflow-hidden max-h-[500px] overflow-y-auto transition-all duration-300">
        <div class="space-y-4">
            @foreach($playweekTeams->groupBy('play_day') as $playDay => $teams)
                <div x-data="{ isExpanded: false }" class="mb-4 bg-white shadow-sm rounded-lg transition-all duration-300">
                    <div class="flex w-full items-center justify-between gap-2 p-4 text-left cursor-pointer" x-on:click="isExpanded = !isExpanded" :class="isExpanded ? 'bg-gray-200' : ''">
                        <x-phosphor-caret-down class="size-6" x-show="!isExpanded"/>
                        <x-phosphor-caret-up class="size-6" x-show="isExpanded"/>
                        {{--                        speeldag dag van de week en datum--}}
                        <span class="flex-1 pl-5">Speeldag {{ Carbon::parse($playDay)->locale('nl')->translatedFormat('l d-m-Y') }}</span>
                    </div>
                    <div x-cloak x-show="isExpanded" x-collapse class="p-3 bg-gray-100">
                        @foreach($teams as $playweekTeam)
                            <div x-data="{ isExpanded: false }" class="mb-4 bg-white shadow-sm rounded-lg transition-all duration-300">
                                <div class="flex w-full items-center justify-between gap-2 p-4 text-left cursor-pointer" x-on:click="isExpanded = !isExpanded" :class="isExpanded ? 'bg-gray-200' : ''">
                                    <x-phosphor-caret-down class="size-6" x-show="!isExpanded"/>
                                    <x-phosphor-caret-up class="size-6" x-show="isExpanded"/>
                                    <span class="flex-1 pl-5">Wedstrijddag {{ $playweekTeam->play_day}} | {{ $playweekTeam->play_hour }}</span>
                                </div>
                                <div x-cloak x-show="isExpanded" x-collapse class="p-3 bg-gray-100">
                                    @foreach($attendances as $attendance)
                                        @if($playweekTeam->play_week_id == $attendance->play_week_id && $playweekTeam->team_id == $attendance->team_id)
                                            <div x-data="{open : false}" class="mb-4 shadow-sm rounded-lg">
                                                <div class="flex items-center justify-between gap-2 bg-white p-4 cursor-pointer border border-gray-400" x-on:click="open = !open" :class="open ? 'bg-gray-200' : ''">
                                                    <x-phosphor-caret-down class="size-6" x-show="!open"/>
                                                    <x-phosphor-caret-up class="size-6" x-show="open"/>
                                                    <span class="flex-1 pl-5">{{ $attendance->user->first_name }}</span>
                                                    @if($attendance->remark)
                                                        <x-phosphor-warning-circle class="text-red-700 size-6 font-bold mr-3"/>
                                                    @endif
                                                </div>
                                                <div x-cloak x-show="open" x-collapse class="p-3 bg-gray-100">
                                                    @if($attendance->remark)
                                                        <p class="font-bold pb-2">Opmerking van {{ $attendance->user->first_name }} {{ $attendance->user->last_name }}</p>
                                                        <span>{{ $attendance->remark }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Formulier voor aanwezigheid en opmerking -->
    <div x-show="showForm" class="bg-gray-400 rounded-2xl p-3 overflow-hidden max-h-[600px] overflow-y-auto transition-all duration-300">
        <div class="space-y-4 overflow-y-auto max-h-[500px]">
            @foreach($playweekTeams as $playweekTeam)
                <div class="bg-white shadow-md rounded-lg p-4 border border-gray-300">
                    <div class="flex justify-between items-start border-b pb-2 mb-2">
                        <div>
                            <p class="text-red-600 font-bold">
                                Wedstrijddag {{ $playweekTeam->play_day }} {{ $playweekTeam->play_hour }}
                            </p>
                            <table class="text-left">
                                <tr>
                                    <td>Thuis</td>
                                    <td class="pl-2">-</td>
                                    <td class="pl-5">Bezoekers</td>
                                </tr>
                                <tr class="text-gray-700">
                                    <td>Westel {{ $playweekTeam->team->name }}</td>
                                    <td class="pl-2">-</td>
                                    <td class="pl-5">{{ $playweekTeam->opponent->name }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <label class="text-black font-semibold">Aanwezig:</label>
                        <x-ttcw.form.toggle-switch color="custom"
                                                   :checked="$attendances->contains(function ($attendance) use ($playweekTeam) {
                                                    return $attendance->play_week_id == $playweekTeam->play_week_id
                                                        && $attendance->team_id == $playweekTeam->team_id
                                                        && $attendance->user_id == auth()->id()
                                                        && $attendance->attendance == 1;
                                                })"
                                                   wire:click="toggleAttendance({{ $playweekTeam->team_id }}, {{ auth()->id() }}, {{ $playweekTeam->play_week_id }})"/>
                    </div>
                    <div class="mt-2">
                        <label for="remark-{{ $playweekTeam->id }}" class="block font-semibold text-gray-700">Opmerking</label>
                        <textarea wire:model="remark"
                                  wire:keydown.enter="saveRemark({{ $playweekTeam->team_id }}, {{ $playweekTeam->play_week_id }})"
                                  class="w-full h-16 border rounded-md p-2"></textarea>
                        @foreach($attendances as $attendance)
                            @if($playweekTeam->play_week_id == $attendance->play_week_id && $playweekTeam->team_id == $attendance->team_id && auth()->id() === $attendance->user_id)
                                @if($attendance->remark)
                                    <p class="font-bold pb-2">Jouw opmerking:</p>
                                @if( $attendance->attendance == 1)
                                    <span class="ml-2">{{ $attendance->remark }}</span>
                                    @endif
                                @endif
                            @endif
                        @endforeach
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</div>
