<div class="max-w- mx-auto space-y-6">

    <!-- Form voor nieuwe training -->
    <div class="p-4 border border-gray-300 rounded-lg shadow-md">
        <div class="flex flex-col gap-4 mb-4">
            <!-- Datum en Tijdstip naast elkaar -->
            <div class="flex flex-row justify-between w-full gap-4">
                <!-- Datum -->
                <div class="w-1/3">

                    <label for="date" class="block text-sm font-medium text-gray-700">Datum*</label>
                    <input wire:model="form.date" id="date" type="date" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>

                <!-- Tijdstip Van en Tot -->
                <div class="flex flex-row w-2/3 gap-3">
                    <div class="w-full">
                        <p>Tijdstip*</p>
                        <div class="flex items-center gap-x-2">
                            <label for="startTime" class="block text-sm font-medium text-gray-700">Van: </label>
                            <input wire:model="form.startTime" id="startTime" type="time" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                    <div class="w-full">
                        <div class="flex items-center pt-6 gap-x-2">
                            <label for="endTime" class="block text-sm font-medium text-gray-700">Tot: </label>
                            <input wire:model="form.endTime" id="endTime" type="time" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-start gap-4 items-end">
                <!-- Herhaling knop -->
                <div class="w-1/3">
                    <x-ttcw.form.button class="w-full px-4 py-2" color="secondary_filled" wire:click="editRepeater()">
                        Herhaling
                    </x-ttcw.form.button>
                </div>
                <!-- Trainer select -->
                <div class="w-2/3">
                    <label for="trainer" class="block text-sm font-medium text-gray-700">Trainer</label>
                    <select wire:model.live="form.user_id" id="trainer" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option>Kies een optie</option>

                        @foreach($trainers as $trainer)
                            <option value="{{ $trainer->id }}">{{ $trainer->first_name }}</option>

                        @endforeach
                    </select>
                </div>
            </div>


        </div>

        <!-- Training inplannen knop -->
        <div class="mt-4">
            <x-ttcw.form.button
                color="primary_filled"
                wire:click="createTraining"
                class="w-full"
                :disabled="!$this->formIsValid">
                Training Inplannen
            </x-ttcw.form.button>
        </div>

    </div>

    <div class="h-96 overflow-y-auto
        [&::-webkit-scrollbar]:w-2
        [&::-webkit-scrollbar-track]:bg-gray-200
        [&::-webkit-scrollbar-thumb]:bg-gray-400">
        <table class="text-center w-full">
            <colgroup>
                <col class="w-20">
                <col class="w-20">
                <col class="w-20">
                <col class="w-20">
            </colgroup>

            <tbody>
            <pre>
            @foreach($trainings as $training)
                <tr class="border p-3">
                    <td class="text-left">
                        <div>
                            Datum
                        </div>
                        <div class="opacity-50">
                            {{ \Carbon\Carbon::parse($training->trainingDay->date)->format('d/m/Y') }}
                        </div>
                    </td>
                    <td class="text-left">
                        <div>
                            Tijdstip
                        </div>
                        <div class="opacity-50">
                            {{ \Carbon\Carbon::parse($training->startTime)->format('H:i') }} - {{ \Carbon\Carbon::parse($training->endTime)->format('H:i') }}
                        </div>
                    </td>
                    <td>
                        <div>
                            Trainer
                        </div>
                        <div class="opacity-50">
                            @if($training->trainingType->name == 'geleide training')
                                {{ $training->user->first_name }}
                            @else
                                {{ $training->trainingType->name }}
                            @endif
                        </div>
                    </td>
                    {{--                    <td class="text-left">Trainer <br> {{ $training->users->type->name }}</td>--}}
                    <td class="flex justify-end">
                        <x-phosphor-pencil class="w-6 cursor-pointer" wire:click="editTraining({{ $training->id }})"/>
                    </td>

                </tr>
            @endforeach
            </pre>
            </tbody>
        </table>
    </div>

    <x-ttcw.livewire-log :trainings="$trainings" />


    <x-dialog-modal id="trainingModal"
                    wire:model.live="showModal">

        <x-slot name="title">
            <div class="flex justify-between items-start">
                <h2>Bijwerken</h2>
                <x-microns-delete
                    class="w-8 h-8 cursor-pointer transition"
                    wire:click="deleteTraining({{ $form->id }})"
                />
            </div>
        </x-slot>

        <x-slot name="content">
            <div>
                <div class="flex flex-col gap-4 mb-4">
                    <!-- Datum en Tijdstip naast elkaar -->
                    <div class="grid grid-cols-2 gap-4 w-full">
                        <!-- Datum -->
                        <div>
                            <label for="date" class="block text-sm font-medium text-gray-700">Datum*</label>
                            <input type="date" id="date"
                                   wire:model.defer="form.date"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>

                        <!-- Tijdstip Van en Tot -->
                        <div class="flex flex-row gap-4">
                            <!-- Van -->
                            <div class="w-1/2">
                                <label for="startTime" class="block text-sm font-medium text-gray-700">Van</label>
                                <input type="time" id="startTime"
                                       wire:model.defer="form.startTime"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>

                            <!-- Tot -->
                            <div class="w-1/2">
                                <label for="endTime" class="block text-sm font-medium text-gray-700">Tot</label>
                                <input type="time" id="endTime"
                                       wire:model.defer="form.endTime"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </x-slot>



        <!-- class: Tijdelijk vraag stellen aan groep over dialog-modal.blade.php -->
        <x-slot name="footer">

            <x-ttcw.form.button @click="$wire.showModal = false" class="w-full px-4 py-2 border-2 !border-[#7BBCC4]" color="secondary">
                Annuleren
            </x-ttcw.form.button>
            <x-ttcw.form.button wire:click="updateTraining({{ $form->id }})" class="w-full px-4 py-2" color="primary_filled">
                Training Bijwerken
            </x-ttcw.form.button>
        </x-slot>

    </x-dialog-modal>

    <x-dialog-modal id="trainingHerhalingModal"
                    wire:model.live="showHerhalingModal">
        <x-slot name="title">
            <h2 class="text-2xl">Herhaling</h2>

        </x-slot>
        <x-slot name="content">


            <!-- Herhaling Inputs -->
            <div class="flex items-center gap-2 mb-4">
                <label for="repeat_every" class="text-sm">Herhaal elke:</label>
                <input
                    type="number"
                    min="1"
                    wire:model.defer="repeatEvery"
                    id="repeat_every"
                    value="1"
                    class="w-16 border border-gray-300 rounded px-2 py-1"
                />

                <select wire:model.defer="repeatType" class="border border-gray-300 rounded px-2 py-1">
                    <option value="week">week</option>
                    <option value="maand">maand</option>
                    <option value="jaar">jaar</option>
                </select>
            </div>

{{--            <div>--}}
{{--                <div>Herhaal op</div>--}}
{{--                <div>--}}

{{--                </div>--}}
{{--            </div>--}}


            <div class="flex flex-col space-y-6">
                <div>
                    Eindigt
                </div>
                <div x-data="{ endType: 'nooit' }" class="pb-2">
                    <label class="flex items-center space-x-2">
                        <input type="radio" value="nooit" x-model="endType" class="text-blue-600 focus:ring-blue-500" />
                        <span>Nooit "max 5 keer"</span>
                    </label>

                    <!-- Na aantal keer -->
                    <label class="flex items-center space-x-2">
                        <input type="radio" value="na" x-model="endType" class="text-blue-600 focus:ring-blue-500" />
                        <input type="number"
                               min="1"
                               x-model="$wire.endAfterCount"
                               class="w-16 border border-gray-300 rounded px-2 py-1 disabled:opacity-50"
                               :disabled="endType !== 'na'" />

                        <span :class="endType !== 'na' ? 'text-gray-400' : ''">keer</span>
                    </label>
                </div>

            </div>

        </x-slot>
        <x-slot name="footer">

            <x-ttcw.form.button @click="$wire.showHerhalingModal = false" class="w-full px-4 py-2 border-2 !border-[#7BBCC4]" color="secondary">
                Annuleren
            </x-ttcw.form.button>
            <x-ttcw.form.button wire:click="createTraining" class="w-full px-4 py-2" color="primary_filled">
                Klaar
            </x-ttcw.form.button>
        </x-slot>

    </x-dialog-modal>

</div>
