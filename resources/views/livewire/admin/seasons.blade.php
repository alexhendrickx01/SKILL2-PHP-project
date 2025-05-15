<div>
    <div class="flex">
        <div class="w-4/5 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl pb-2">Seizoenen</p>
                    <div class="mb-4">
                        {{--Filters hier--}}
                    </div>
                    {{-- error messages --}}
                    @if ($errors->any())
                        <x-ttcw.alert type="danger">
                            <x-ttcw.list>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </x-ttcw.list>
                        </x-ttcw.alert>
                    @endif
                </div>
                <x-ttcw.section>
                    <!-- Scrollbare container toegevoegd rondom de tabel -->
                    <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                        <table class="text-center w-full" x-data="{ openAdd: false, openEdit: false }">
                            <colgroup>
                                <col class="w-max">
                                <col class="w-max">
                                <col class="w-max">
                                <col class="w-max">
                                <col class="w-max">

                            </colgroup>
                            <thead class="sticky top-0 z-10">
                            <tr class="bg-gray-200 [&>th]:p-2">
                                <th>Jaar</th>
                                <th>Begindatum</th>
                                <th>Einddatum</th>
                                <th>Actief</th>
                                {{-- Add knop --}}
                                <th class="text-center">
                                    <x-phosphor-plus-circle @click="openAdd = true" wire:click="newRegistration"
                                                            class="w-6 text-gray-500 hover:text-success"/>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <!-- Add Form -->
                            <tr x-show="openAdd" @click.away="openAdd = false" class="bg-gray-100">
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="Jaar" wire:model="year"/>
                                </td>
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="startDate"/>
                                </td>
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd" wire:model="endDate"/>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.toggle-switch class="w-full" wire:model="active"></x-ttcw.form.toggle-switch>
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openAdd = false" wire:click="createSeason"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            <!-- Edit Form -->
                            <tr x-show="openEdit" @click.away="openEdit = false" class="bg-gray-100">
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="Jaar" wire:model="year"/>
                                </td>
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="startDate"/>
                                </td>
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd" wire:model="endDate"/>
                                </td>
                                <td class="-2">
                                    <x-ttcw.form.toggle-switch
                                        class="w-full"
                                        wire:model="active"
                                        :checked="$active == 1">
                                    </x-ttcw.form.toggle-switch>

                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openEdit = false"
                                                               wire:click="updateSeason({{ $editingSeasonId }})"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            @foreach($seasons as $season)
                                <tr wire:key="{{ $season->id}}" class="border-t border-gray-300 [&>td]:p-2">
                                    <td>{{ $season->year }}</td>
                                    <td>{{ $season->startDate }}</td>
                                    <td>{{ $season->endDate }}</td>
                                    @if($season->active == 1)
                                        <td>
                                            <x-ttcw.form.toggle-switch checked="true"
                                                                       disabled="true"></x-ttcw.form.toggle-switch>
                                        </td>
                                    @else
                                        <td>
                                            <x-ttcw.form.toggle-switch checked="false"
                                                                       disabled="true"></x-ttcw.form.toggle-switch>
                                        </td>
                                    @endif
                                    <td>
                                        <div class="flex gap-1 justify-center">
                                            <x-phosphor-pencil-line-duotone @click="openEdit = true"
                                                                            wire:click="editSeason({{ $season->id }})"
                                                                            class="w-5 text-gray-500 hover:text-black"/>
                                            <x-phosphor-trash-duotone wire:click="deleteSeason({{ $season->id }})"
                                                                      class="w-5 text-gray-500 hover:text-error"/>
                                        </div>
                                    </td>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                </x-ttcw.section>
            </div>
        </div>
        <div class="w-1/5 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl pb-2">Seizoen Type</p>
                    <div class="mb-4">
                        {{--Filters hier--}}
                    </div>
                </div>
                <x-ttcw.section>
                    <!-- Scrollbare container toegevoegd rondom de tabel -->
                    <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                        <table class="w-full" x-data="{ openTypeAdd: false, openTypeEdit: false }">
                            <colgroup>
                                <col class="w-max">
                                <col class="w-16">
                            </colgroup>
                            <thead class="sticky top-0 z-10">
                            <tr class="bg-gray-200 [&>th]:p-2">
                                <th>Naam</th>
                                <th class="text-center">
                                    <x-phosphor-plus-circle @click="openTypeAdd = true" wire:click="newType"
                                                            class="w-6 text-gray-500 hover:text-success cursor-pointer"/>
                                </th>
                            </tr>
                            <!-- Add Form -->
                            <tr x-show="openTypeAdd" @click.away="openTypeAdd = false" class="bg-gray-100">
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="Name" wire:model="typeName"/>
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openTypeAdd = false" wire:click="createType()"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            <!-- Edit Form -->
                            <tr x-show="openTypeEdit" @click.away="openTypeEdit = false" class="bg-gray-100">
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="Name" wire:model="typeName"/>
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openTypeEdit = false"
                                                               wire:click="updateType({{ $editingTypeId }})"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($seasonTypes as $type)
                                <tr class="border-t border-gray-300 [&>td]:p-2">
                                    <td>{{ $type->name }}</td>
                                    <td>
                                        <div class="flex gap-1 justify-center">
                                            <x-phosphor-pencil-line-duotone @click="openTypeEdit = true"
                                                                            wire:click="editType({{ $type->id }})"
                                                                            class="w-5 text-gray-500 hover:text-black"/>
                                            <x-phosphor-trash-duotone wire:click="deleteType({{ $type->id }})" class="w-5 text-gray-500 hover:text-error"/>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-ttcw.section>
            </div>
        </div>
    </div>
    <div class="flex">
        <div class="w-4/5 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl pb-2">Prijs</p>
                    <div class="mb-4">
                        {{--Filters hier--}}
                    </div>
                    {{-- error messages --}}
                    @if ($errors->any())
                        <x-ttcw.alert type="danger">
                            <x-ttcw.list>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </x-ttcw.list>
                        </x-ttcw.alert>
                    @endif
                </div>
                <x-ttcw.section>
                    <!-- Scrollbare container toegevoegd rondom de tabel -->
                    <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                        <table class="text-center w-full" x-data="{ openPriceAdd: false, openPriceEdit: false }">
                            <colgroup>
                                <col class="w-max">
                                <col class="w-max">
                                <col class="w-max">
                                <col class="w-max">
                            </colgroup>
                            <thead class="sticky top-0 z-10">
                            <tr class="bg-gray-200 [&>th]:p-2">
                                <th>Seizoentype</th>
                                <th>Seizoen</th>
                                <th>Prijs</th>
                                {{-- Add knop --}}
                                <th class="text-center">
                                    <x-phosphor-plus-circle @click="openPriceAdd = true" wire:click="newPrice"
                                                            class="w-6 text-gray-500 hover:text-success"/>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <!-- Add Form -->
                            <tr x-show="openPriceAdd" @click.away="openPriceAdd = false" class="bg-gray-100">
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="seasonType">
                                        <option value="">Selecteer Seizoentype</option>
                                        @foreach($seasonTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="season">
                                        <option value="">Selecteer Seizoen</option>
                                        @foreach($seasons as $season)
                                            <option value="{{ $season->id }}">{{ $season->year }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="prijs" wire:model="price"/>
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openPriceAdd = false" wire:click="createPrice"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            <!-- Edit Form -->
                            <tr x-show="openPriceEdit" @click.away="openPriceEdit = false" class="bg-gray-100">
                                <td class="text-left p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="seasonType">
                                        <option value="">Selecteer Seizoentype</option>
                                        @foreach($seasonTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="season">
                                        <option value="">Selecteer Seizoen</option>
                                        @foreach($seasons as $season)
                                            <option value="{{ $season->id }}">{{ $season->year }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="p-2">
                                    <x-input class="w-full" type="text" placeholder="prijs" wire:model="price"/>
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openPriceEdit = false"
                                                               wire:click="updatePrice({{ $editingPriceId }})"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            @foreach($prices as $price)
                                <tr wire:key="{{ $price->id}}" class="border-t border-gray-300 [&>td]:p-2">
                                    <td>{{ $price->seasonType->name ?? 'Onbekend' }}</td>
                                    <td>{{ $price->season->year ?? 'Onbekend' }}</td>
                                    <td>{{ $price->price }}</td>
                                    <td>
                                        <div class="flex gap-1 justify-center">
                                            <x-phosphor-pencil-line-duotone @click="openPriceEdit = true"
                                                                            wire:click="editPrice({{ $price->id }})"
                                                                            class="w-5 text-gray-500 hover:text-black"/>
                                            <x-phosphor-trash-duotone wire:click="deletePrice({{ $price->id }})"
                                                                      class="w-5 text-gray-500 hover:text-error"/>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                </x-ttcw.section>
            </div>
        </div>
    </div>
</div>
