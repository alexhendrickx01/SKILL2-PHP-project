<x-t-t-c-westel-layout>
    <x-slot name="title">Training aanwezigheid</x-slot>

    <div class="flex w-full flex-col gap-4 text-on-surface dark:text-on-surface-dark bg-gray-300 rounded-2xl p-3">
        <div class="overflow-hidden rounded-radius border border-outline max-h-[500px] overflow-y-auto">
            @foreach($trainings as $training)
                <div x-data="{ isExpanded: false }" class="mb-4 bg-white shadow-sm rounded-lg">
                    <div class="flex w-full items-center justify-between gap-2 bg-surface-alt p-4 text-left underline-offset-2" x-on:click="isExpanded = ! isExpanded">
                        <x-phosphor-caret-down class="size-6" x-show="!isExpanded"/>
                        <x-phosphor-caret-up class="size-6" x-show="isExpanded"/>
                        @if($training->user_id)
                            <span class="flex-1 pl-5">{{ $training->trainingDay->date }} | {{ $training->startTime }} - {{ $training->endTime }} ({{ $training->trainingType->name }} - {{$training->users->first_name }} {{$training->users->last_name}})</span>
                        @else
                            <span class="flex-1 pl-5">{{ $training->trainingDay->date }} | {{ $training->startTime }} - {{ $training->endTime }} ({{ $training->trainingType->name }})</span>
                        @endif
                    </div>
                    <div x-cloak x-show="isExpanded" id="trainingInfo" x-collapse>
                        <div class="flex items-center">
                            <p class="mr-2 pe-3 pl-1">Aanwezig</p>
                            <x-toggle-switch color="success"/>
                        </div>

                                @foreach($attendances as $attendance)
                                    @if($training->training_day_id == $attendance->training_day_id && $training->training_type_id == $attendance->training_type_id)
                                <div x-data="{open : false}" class="mb-4 bg-white shadow-sm rounded-lg p-4">
                                    <div class="flex w-full items-center justify-between gap-2 bg-surface-alt pl-4 text-left underline-offset-2 border border-b-gray-400 py-5 " x-on:click="open = ! open">
                                        <x-phosphor-caret-down class="size-6" x-show="!open"/>
                                        <x-phosphor-caret-up class="size-6" x-show="open"/>
                                        <span class="flex-1 pl-5">
                <div>{{$attendance->user->first_name}}</div>
            </span></div>
                                    <div x-cloak x-show="open" id="trainingInfo" x-collapse class="flex flex-col">
                                        <textarea placeholder="Opmerking" class="ml-5 flex-1 my-2"></textarea>
                                        <x-button class="self-end">Opslaan</x-button>
                                    </div>

                                </div>
                                    @endif
                                @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-t-t-c-westel-layout>
