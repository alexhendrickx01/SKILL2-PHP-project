<div>
    <div class="flex flex-col gap-4 items-center">
        <h1 class="font-bold text-3xl">Ploegopstelling genereren</h1>
        <div class="text-1xl">
            {{-- toont huidige datum in dag, maand --}}
            <p>Vandaag is het {{ now()->format('j F') }}.</p>
            <p>Selecteer een speeldag.</p>
        </div>
        <div class="text-sm">
            <p>Aankomende match</p>
        </div>
    </div>


    {{-- Calendar --}}
    <div class="p-4">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b">
                {{-- navigation button | previous month--}}
                <button wire:click="previousMonth" class="text-gray-600 hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                {{-- Title of current month --}}
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ $monthName }}
                </h2>
                {{-- navigation button | next month--}}
                <button wire:click="nextMonth" class="text-gray-600 hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            {{-- Calendar grid --}}
            <div class="p-4">
                <div class="grid grid-cols-7 gap-2 mb-2">
                    <div class="text-center font-medium">Zo</div>
                    <div class="text-center font-medium">Ma</div>
                    <div class="text-center font-medium">Di</div>
                    <div class="text-center font-medium">Wo</div>
                    <div class="text-center font-medium">Do</div>
                    <div class="text-center font-medium">Vr</div>
                    <div class="text-center font-medium">Za</div>
                </div>

                <div class="grid grid-cols-7 gap-2">
                    <!-- Previous month days -->
                    @foreach($prevMonthDays as $day)
                        <div class="text-center py-2 text-gray-400">{{ $day }}</div>
                    @endforeach

                    <!-- Current month days -->
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $date = sprintf('%s-%02d-%02d', $form->currentYear, $form->currentMonth, $day);
                            $isToday = $currentDay == $day && $currentMonth;
                            $isSelected = $selectedDate == $date;
                            $hasMatch = in_array($date, $matchDates);
                        @endphp

                        {{-- selects date you click on --}}
                        <div
                            wire:click="selectDate('{{ $date }}')"
                            wire:dblclick="navigateToTeamGeneration('{{ $date }}')"
                            class="relative text-center py-2 rounded cursor-pointer {{ $isToday || $isSelected ? 'bg-blue-100' : 'hover:bg-gray-100' }} {{ $isSelected ? 'border border-blue-500' : '' }}"
                        >
                            {{ $day }}

                            @if($hasMatch)
                                <div class="absolute bottom-1 left-0 right-0 flex justify-center">
                                    <div class="h-1 w-1 bg-red-500 rounded-full"></div>
                                </div>
                            @endif
                        </div>
                    @endfor

                    <!-- Next month days -->
                    @for($day = 1; $day <= $nextMonthDays; $day++)
                        <div class="text-center py-2 text-gray-400">{{ $day }}</div>
                    @endfor
                </div>
            </div>
        </div>

        @if(in_array($selectedDate, $matchDates))
            <div class="mt-4 bg-white rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold mb-2">Match on {{ date('F j, Y', strtotime($selectedDate)) }}</h3>
                <p>Double-click on the date to generate teams for this match.</p>
            </div>
        @endif
    </div>
</div>

