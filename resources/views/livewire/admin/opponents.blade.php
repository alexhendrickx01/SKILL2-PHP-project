{{--Alex Hendrickx - r0892196--}}
<div class="flex items-start">
    <div class="w-4/5 p-4">
        <div>
            <p class="font-bold text-xl pb-2">Tegenstanders</p>
            <p class="text-xl font-medium mb-2">Filters</p>
        </div>
        <div class="flex gap-4 py-4">
            {{--Filters hier--}}
            <!-- Search Bar -->
            <div class=" w-full md:w-36">
                <div class="inset-y-0 flex items-center">
                    <x-ttcw.form.search
                        id="filter"
                        placeholder="Filter tegenstander" />
                </div>
            </div>
        </div>

        {{-- Table with users --}}
        <x-ttcw.section>
            <!-- Scrollbare container toegevoegd rondom de tabel -->
            <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                <table class="text-center w-full">
                    <colgroup>
                        <col class="w-1/4">
                        <col class="w-1/4">
                        <col class="w-1/4">
                        <col class="w-1/4">
                        <col class="w-10">
                        <col class="w-10">
                    </colgroup>
                    <thead class="sticky top-0 z-10">
                    <tr class="bg-gray-200 [&>th]:p-2">
                        <th class="text-left">Tegenstander</th>
                        <th>Datum</th>
                        <th>Tijd</th>
                        <th>Team</th>
                        <th></th>
                        <th class="text-center flex justify-end">
                            <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success "
                                                    />
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($opponents as $opponent)
                        <tr
                            class="border-t border-gray-300 [&>td]:p-2">
                            <td class="text-left font-semibold">{{$opponent->opponent->name}}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($opponent->play_day)->format('d/m/Y') }}

                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($opponent->play_hour)->format('H:i') }}u

                            </td>
                            <td>
                                {{$opponent->team->name}}
                            </td>




                            <td>
                                <div class="flex gap-1 justify-end">
                                    <x-phosphor-pencil class="w-6 cursor-pointer" wire:click="editPlayWeekTeam({{ $opponent->id }})"/>

                                </div>
                            </td>
                            <td>
                                <div
                                    wire:click="deleteOpponent({{ $opponent->id }})"
                                    wire:confirm="Are you sure you want to delete this record?"
                                    class="flex gap-1 justify-end">
                                    <x-phosphor-trash-duotone class="w-6 cursor-pointer"/>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </x-ttcw.section>
    </div>


    {{-- Modal for add and update opponents--}}
    <x-dialog-modal id="userModal" wire:model.live="showModal">
        <x-slot name="title">
            <h2>{{ $form->id }}</h2>
        </x-slot>
        <x-slot name="content">
            <div class="flex-1">
                <x-label for="type_id" value="Type" />
                <x-ttcw.form.select id="type_id" class="block mt-1 w-full">
                    <option value="">Selecteer een team</option>
                    {{--                        @foreach($uniqueTypes as $type_id)--}}
                    {{--                            <option value="{{ $type_id->id }}">{{ $type_id->name }}</option>--}}
                    {{--                        @endforeach--}}
                </x-ttcw.form.select>
            </div>
            <div class="flex-1">
                <x-label for="type_id" value="Type" />
                <x-ttcw.form.select id="type_id" class="block mt-1 w-full">
                    <option value="">Selecteer een tegenstander</option>
                    {{--                        @foreach($uniqueTypes as $type_id)--}}
                    {{--                            <option value="{{ $type_id->id }}">{{ $type_id->name }}</option>--}}
                    {{--                        @endforeach--}}
                </x-ttcw.form.select>
            </div>
            {{-- Phone Number & type on sam line --}}
            <div class="flex gap-4 mt-4">
                <div class="flex-1">
                    <x-label for="playday" value="Speeldag"/>
                    <x-input id="playday" type="date"
                             wire:model.defer="form.date"
                             class="block mt-1 w-full" />
                </div>
                <div class="flex-1">
                    <x-label for="playhour" value="Speeluur"/>
                    <x-input id="playhour" type="time"
                             wire:model.defer="form.date"
                             class="block mt-1 w-full" />
                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button @click="$wire.showModal = false">Cancel</x-secondary-button>
            <x-ttcw.form.button color="success"
                                class="ml-2">Save
            </x-ttcw.form.button>
        </x-slot>
    </x-dialog-modal>
</div>
