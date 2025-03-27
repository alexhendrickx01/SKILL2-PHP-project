<div class="max-w- mx-auto space-y-6">
    <!-- Form voor nieuwe training -->
    <div class="p-4 border border-gray-300 rounded-lg shadow-md">
        <div class="flex flex-col gap-4 mb-4">
            <!-- Datum en Tijdstip naast elkaar -->
            <div class="flex flex-row justify-between w-full gap-4">
                <!-- Datum -->
                <div class="w-1/3">
                    <label for="date" class="block text-sm font-medium text-gray-700">Datum*</label>
                    <input type="date" id="date" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="2023-01-27">
                </div>

                <!-- Tijdstip Van en Tot -->
                <div class="flex flex-row w-2/3 gap-4">
                    <div class="w-1/2">
                        <p>Tijdstip*</p>
                        <div class="flex items-center">
                            <label for="startTime" class="block text-sm font-medium text-gray-700">Van</label>
                            <input type="time" id="startTime" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="13:00">
                        </div>
                    </div>
                    <div class="w-1/2">
                        <div class="flex items-center p-6">
                            <label for="endTime" class="block text-sm font-medium text-gray-700">Tot</label>
                            <input type="time" id="endTime" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="14:30">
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
                        <option>Vincent Hofman</option>
                    </select>
                </div>
            </div>


        </div>

        <!-- Training inplannen knop -->
        <div class="flex justify-end mt-4">
            <button class="bg-red-500 text-white px-6 py-2 rounded-md shadow hover:bg-red-600">Training Inplannen</button>
        </div>
    </div>

    <div>
        <table class="text-center w-full">
            <colgroup>
                <col class="w-20">
                <col class="w-20">
                <col class="w-20">
                <col class="w-20">
            </colgroup>

            <tbody>
            @foreach($trainings as $training)
                <tr class="border rounded [&>td]:p-2">
                    <td class="text-left">Datum <br> {{ $training->trainingDay->date }}</td>
                    <td class="text-left">Tijdstip <br> {{ $training->startTime }} - {{ $training->endTime }}</td>
                    <td class="text-left">Trainer <br> {{ $training->trainingType->name }}</td>
{{--                    <td class="text-left">Trainer <br> {{ $training->users->type->name }}</td>--}}
                    <td class="flex justify-end">
                        <x-lucide-pencil class="w-6 cursor-pointer"/>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
