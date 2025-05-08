<div class="flex items-start">
    <div class="w-4/5 p-4">
        <div>
            <p class="font-bold text-xl pb-2">Opponents</p>
            <p class="text-xl font-medium mb-2">Filters</p>
        </div>
        <div class="flex gap-4 py-4">
            {{--Filters hier--}}
            <!-- Search Bar -->
            <div class="relative w-full md:w-36">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <x-ttcw.form.search
                        id="filter"
                        wire:model.live.debounce.250ms="filter"
                        placeholder="Filter name" />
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
                        <col class="w-max">
                        <col class="w-32">
                        <col class="w-34">
                        <col class="w-28">
                        <col class="w-34">
                        <col class="w-16">
                    </colgroup>
                    <thead class="sticky top-0 z-10">
                    <tr class="bg-gray-200 [&>th]:p-2">
                        <th class="text-left">Tegenstander</th>
                        <th>Datum</th>
                        <th>Tijd</th>
                        <th>Ploeg</th>
                        <th>Afdeling</th>
                        <th class="text-center flex justify-center">
                            <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success "
                                                    wire:click="newType()"/>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($opponents as $opponent)
                        <tr
                            class="border-t border-gray-300 [&>td]:p-2">
                            <td class="text-left font-semibold">{{$opponent->opponent->name}}</td>
                            <td>
                                {{$opponent->play_day}}
                            </td>
                            <td>
                                {{$opponent->play_hour}}
                            </td>
                            <td>
                                {{$opponent->team->name}}
                            </td>
                            <td>
                                {{$opponent->gameAttendance->first()?->user_id}}
                            </td>



                            <td>
                                <div class="flex gap-1 justify-center">
                                    <x-phosphor-pencil-line-duotone
                                        class="w-5 text-gray-500 hover:text-black cursor-pointer"/>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </x-ttcw.section>
    </div>


    {{-- Modal for add and update user--}}
    <x-dialog-modal id="userModal" wire:model.live="showModal">
        <x-slot name="title">
            <h2>hey</h2>
        </x-slot>
        <x-slot name="content">
            <div class="mt-4">
                <x-label for="email" value="email"/>
                <x-input id="email" type="email" class="block mt-1 w-full "/>
            </div>
            {{-- Phone Number & type on sam line --}}
            <div class="flex gap-4 mt-4">
                <div class="flex-1">
                    <x-label for="Telefoonnummer" value="Telefoonnummer"/>
                    <x-input id="Telefoonnummer" class="block mt-1 w-full" />
                </div>
                <div class="flex-1">
                    <x-label for="type_id" value="Type" />
                    <x-ttcw.form.select id="type_id" class="block mt-1 w-full">
                        <option value="">Selecteer een type</option>
{{--                        @foreach($uniqueTypes as $type_id)--}}
{{--                            <option value="{{ $type_id->id }}">{{ $type_id->name }}</option>--}}
{{--                        @endforeach--}}
                    </x-ttcw.form.select>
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
