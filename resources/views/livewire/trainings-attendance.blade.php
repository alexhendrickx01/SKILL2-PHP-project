<div>
    <h1 class="text-4xl font-bold mb-4 text-center my-4 text-secondary">Overzicht aanwezigheid trainingen</h1>
    <div class="flex w-full flex-col gap-4 bg-gray-400 rounded-2xl p-3 overflow-hidden max-h-[500px] overflow-y-auto">
        <div class="overflow-hidden rounded-radius max-h-[500px] overflow-y-auto">
            @foreach($trainings as $training)
                <div x-data="{ isExpanded: false }" class="mb-4 bg-white shadow-sm rounded-lg" :class="isExpanded ? 'pb-1' : ''">
                    <div class="flex w-full items-center justify-between gap-2 p-4 text-left underline-offset-2" x-on:click="isExpanded = !isExpanded" :class="isExpanded ? 'bg-gray-200' : ''">
                        <x-phosphor-caret-down class="size-6" x-show="!isExpanded"/>
                        <x-phosphor-caret-up class="size-6" x-show="isExpanded"/>
                        @if($training->user_id)
                            <span class="flex-1 pl-5">{{ $training->trainingDay->date }} | {{ $training->startTime }} - {{ $training->endTime }} ({{ $training->trainingType->name }} - {{$training->users->first_name }} {{$training->users->last_name}})</span>
                        @else
                            <span class="flex-1 pl-5">{{ $training->trainingDay->date }} | {{ $training->startTime }} - {{ $training->endTime }} ({{ $training->trainingType->name }})</span>
                        @endif
                    </div>
                    <div x-cloak x-show="isExpanded" id="trainingInfo" x-collapse :class="isExpanded ? 'bg-gray-200' : ''">
                        <div class="flex items-center mb-3">
                            <p class="mr-2 pe-3 pl-1">Aanwezig</p>
                            <x-ttcw.form.toggle-switch
                                color="custom"
                                :checked="$attendances->contains(function($attendance) use ($training) {
                                    return $attendance->training_day_id == $training->training_day_id && $attendance->training_type_id == $training->training_type_id && $attendance->user_id == auth()->id();
                                })"
                                wire:click="toggleAttendance({{ $training->trainingDay->id }}, {{ auth()->id() }}, {{ $training->trainingType->id }})"
                            />
                        </div>
                        @foreach($attendances as $attendance)
                            @if($training->training_day_id == $attendance->training_day_id && $training->training_type_id == $attendance->training_type_id)
                                <div x-data="{ open: false }" class="mb-4 shadow-sm rounded-lg">
                                    <div class="flex items-center justify-between gap-2 bg-white pl-4 pr-4 text-left border border-b-gray-400 py-5 mx-3" x-on:click="open = ! open" :class="open ? 'bg-gray-200' : ''">
                                        <x-phosphor-caret-down class="size-6" x-show="!open"/>
                                        <x-phosphor-caret-up class="size-6" x-show="open"/>
                                        <span class="flex-1 pl-5">{{ $attendance->user->first_name }} {{ $attendance->user->last_name }}</span>

                                        @if($attendance->comment)
                                            <x-phosphor-warning-circle class="text-red-700 size-6 font-bold mr-3"/>
                                        @endif
                                    </div>

                                    <div x-cloak x-show="open" x-collapse class="flex flex-col p-4" :class="open ? 'bg-gray-200' : ''">
                                        @if($attendance->comment && auth()->id() !== $attendance->user_id)
                                            <p class="font-bold pb-2">Opmerking van {{ $attendance->user->first_name }}:</p>
                                            <span class="ml-2">{{ $attendance->comment }}</span>
                                        @endif
                                        @if(auth()->id() === $attendance->user_id)
                                            <p class="font-bold pb-2">Jouw opmerking:</p>
                                            <textarea
                                                class="w-full p-2 border rounded-lg"
                                                wire:model="comments.{{ $attendance->training_day_id }}_{{ $attendance->training_type_id }}"
                                                wire:keydown.enter="saveComment({{ $attendance->training_day_id }}, {{ $attendance->training_type_id }})"
                                                x-init="$el.focus()">
                                            </textarea>
                                                <span class="ml-2">{{ $attendance->comment }}</span>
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
</div>
