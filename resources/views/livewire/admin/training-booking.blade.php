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
                <div class="flex flex-row w-2/3 gap-4">
                    <div class="w-1/2">
                        <p>Tijdstip*</p>
                        <div class="flex items-center">
                            <label for="startTime" class="block text-sm font-medium text-gray-700">Van</label>
                            <input wire:model="form.startTime" id="startTime" type="time" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                    <div class="w-1/2">
                        <div class="flex items-center p-6">
                            <label for="endTime" class="block text-sm font-medium text-gray-700">Tot</label>
                            <input wire:model="form.endTime" id="endTime" type="time" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-start gap-4 items-end">
                <!-- Herhaling knop -->
                <div class="w-1/3">
                    <x-ttcw.form.button class="w-full px-4 py-2" color="secondary_filled">
                        Herhaling
                    </x-ttcw.form.button>
                </div>
                <!-- Trainer select -->
                <div class="w-2/3">
                    <label for="trainer" class="block text-sm font-medium text-gray-700">Trainer</label>
                    <select wire:model.live="form.user_id" id="trainer" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Geen trainer</option>

                        @foreach($unique_trainings as $unique_training)
                            @if($unique_training->user)
                                <option value="{{ $unique_training->user->id }}">{{ $unique_training->user->first_name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>


        </div>

        <!-- Training inplannen knop -->
        <div class="mt-4">
            <x-ttcw.form.button color="primary_filled"
                                wire:click="createTraining()"
                                class="w-full">Training Inplannen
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
            @foreach($trainings as $training)
                <tr class="border p-3">
                    <td class="text-left">Datum <br> {{ $training->trainingDay->date }}</td>
                    <td class="text-left">Tijdstip <br> {{ \Carbon\Carbon::parse($training->startTime)->format('H:i') }} - {{ \Carbon\Carbon::parse($training->endTime)->format('H:i') }}</td>
                    @if($training->trainingType->name == 'geleide training')
                        <td>
                            {{ $training->user->first_name }}
                        </td>
                    @else
                        <td>

                            {{ $training->trainingType->name }}
                        </td>
                    @endif
                    {{--                    <td class="text-left">Trainer <br> {{ $training->users->type->name }}</td>--}}
                    <td class="flex justify-end">
                        <x-lucide-pencil class="w-6 cursor-pointer" wire:click="editTraining({{ $training->id }})"/>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <x-ttcw.livewire-log :trainings="$trainings" />


    <x-dialog-modal id="trainingModal"
                    wire:model.live="showModal">
        <x-slot name="title">
            <h2>Bijwerken

            </h2>
        </x-slot>
        <x-slot name="content">
            <p>{{ $form->id }}</p>
            <div class="p-4 border border-gray-300 rounded-lg shadow-md">
                <div class="flex flex-col gap-4 mb-4">
                    <!-- Datum en Tijdstip naast elkaar -->
                    <div class="flex flex-row justify-between w-full gap-4">
                        <!-- Datum -->
                        <div class="w-1/3">
                            <label for="date" class="block text-sm font-medium text-gray-700">Datum*</label>
                            <input type="date" id="date" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ \Carbon\Carbon::parse($form->date)->format('Y-m-d') }}">
                        </div>



                        <!-- Tijdstip Van en Tot -->
                        <div class="flex flex-row w-2/3 gap-4">
                            <div class="w-1/2">
                                <p>Tijdstip*</p>
                                <div class="flex items-center">
                                    <label for="startTime" class="block text-sm font-medium text-gray-700">Van</label>
                                    <input type="time" id="startTime" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ $form->startTime }}">
                                </div>
                            </div>
                            <div class="w-1/2">
                                <div class="flex items-center p-6">
                                    <label for="endTime" class="block text-sm font-medium text-gray-700">Tot</label>
                                    <input type="time" id="endTime" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ $form->endTime }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-row justify-start gap-4 items-end">
                        <!-- Herhaling knop -->
                        <div class="w-1/3">
                            <x-ttcw.form.button class="w-full px-4 py-2" color="secondary_filled">
                                Herhaling
                            </x-ttcw.form.button>
                        </div>
                        <!-- Trainer select -->
                        <div class="w-2/3">
                            <label for="trainer" class="block text-sm font-medium text-gray-700">Trainer</label>
                            <select id="trainer" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option>Geen trainer</option>

                                @foreach($unique_trainings as $unique_training)
                                    @if($unique_training->user)
                                        <option value="{{ $unique_training->user->id }}" {{ $unique_training->user->id == $form->user_id ? 'selected' : '' }}>
                                            {{ $unique_training->user->first_name }}
                                        </option>
                                    @else
                                        <option>Geen trainer</option>
                                    @endif
                                @endforeach

                                <!-- Als je een specifieke user_id hebt die niet in $unique_trainings zit -->
                                @if($form->user_id && !$unique_trainings->contains('user_id', $form->user_id))
                                    <option value="{{ $form->user_id }}" selected>
                                        {{ $form->user->first_name }}
                                    </option>
                                @endif
                            </select>

                    </div>


                </div>

                <!-- Training inplannen knop -->
                <div class="mt-4">
                    <button class="bg-red-500  w-full text-white px-6 py-2 rounded-md shadow hover:bg-red-600">Training Inplannen</button>
                </div>
            </div>

        </x-slot>
        <x-slot name="footer">
            <x-secondary-button @click="$wire.showModal = false">Cancel</x-secondary-button>
        </x-slot>
    </x-dialog-modal>

</div>
