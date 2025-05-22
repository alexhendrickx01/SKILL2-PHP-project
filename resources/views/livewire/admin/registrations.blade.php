{{--Asan Yousoupov R0915550--}}
<div>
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
    <div class="flex">

        {{--        inschrijvingen--}}
        <div class="w-4/5 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl pb-4">Inschrijvingen</p>
                    <div class="mb-6 w-1/4">
                        {{--Filters hier--}}
                        <x-ttcw.form.search placeholder="Search email"
                                            wire:model.live.debounce.500ms="filter"
                                            class="placeholder-gray-300">
                        </x-ttcw.form.search>
                    </div>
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
                                <col class="w-36">
                                <col class="w-36">
                                <col class="w-36">
                                <col class="w-36">
                                <col class="w-36">
                                <col class="w-24">
                                <col class="w-12">
                            </colgroup>
                            <thead class="sticky top-0">
                            <tr class="bg-gray-200 [&>th]:p-2">
                                <th class="text-left">Email</th>
                                <th>Seizoen</th>
                                <th>Type</th>
                                <th>Inschrijfdatum</th>
                                <th>Betaaldatum</th>
                                <th>Goedkeurdatum</th>
                                <th>Klassement</th>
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
                                    <x-input class="w-full" type="text" placeholder="Email"
                                             wire:model="form.user_email"/>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="form.season_id">
                                        <option value="">Selecteer</option>
                                        @foreach($seasons as $season)
                                            <option value="{{ $season->id }}">{{ $season->year }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="form.season_type_id">
                                        <option value="">Selecteer</option>
                                        @foreach($season_types as $seasonType)
                                            <option value="{{ $seasonType->id }}">{{ $seasonType->name }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="form.registration_date"/>
                                </td>
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="form.payment_date"/>
                                </td>
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="form.approval_date"/>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="form.ranking_id">
                                        <option value="">/</option>
                                        @foreach($rankings as $ranking)
                                            <option value="{{ $ranking->id }}">{{ $ranking->name }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openAdd = false" wire:click="createRegistration"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            <!-- Edit Form -->
                            <tr x-show="openEdit" @click.away="openEdit = false" class="bg-gray-100">
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="Email"
                                             wire:model="form.user_email"/>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="form.season_id">
                                        @foreach($seasons as $season)
                                            <option value="{{ $season->id }}">{{ $season->year }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="form.season_type_id">
                                        @foreach($season_types as $seasonType)
                                            <option value="{{ $seasonType->id }}">{{ $seasonType->name }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="form.registration_date"/>
                                </td>
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="form.payment_date"/>
                                </td>
                                <td class="text-left p-2">
                                    <x-input class="w-full" type="text" placeholder="jjjj-mm-dd"
                                             wire:model="form.approval_date"/>
                                </td>
                                <td class="p-2">
                                    <x-ttcw.form.select class="w-full" wire:model="form.ranking_id">parameters
                                        <option value="">/</option>
                                        @foreach($rankings as $ranking)
                                            <option value="{{ $ranking->id }}">{{ $ranking->name }}</option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center text">
                                        <x-phosphor-check-bold @click="openEdit = false"
                                                               wire:click="updateRegistration({{ $form->id }})"
                                                               class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                            @foreach($registrations as $registration)
                                <tr wire:key="{{ $registration->id}}" class="border-t border-gray-300 [&>td]:p-2">
                                    <td class="text-left font-semibold">{{ $registration->user->email }}</td>
                                    <td>{{ $registration->season->year }}</td>
                                    <td>{{ $registration->season_type->name }}</td>
                                    <td>{{ $registration->registration_date }}</td>
                                    <td>{{ $registration->payment_date }}</td>
                                    <td>{{ $registration->approval_date }}</td>
                                    <td>{{ optional($registration->ranking)->name }}</td>
                                    <td>
                                        <div class="flex gap-1 justify-center">
                                            <x-phosphor-pencil-line-duotone @click="openEdit = true"
                                                                            wire:click="editRegistration({{ $registration->id }})"
                                                                            class="w-5 text-gray-500 hover:text-black"/>
                                            <x-phosphor-trash-duotone
                                                wire:click="deleteRegistration({{ $registration->id }})"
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

        {{--        klassementen--}}
        <div class="w-1/5 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl mb-2">Klassementen</p>
                    <div class="py-4" style="visibility: hidden; height: 76px;">
                    </div>
                    <x-ttcw.section>
                        <!-- Scrollbare container toegevoegd rondom de tabel -->
                        <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                            <table class="w-full" x-data="{ openAdd: false, openEdit: false }">
                                <colgroup>
                                    <col class="w-1/2">
                                    <col class="w-1/2">
                                    <col class="w-16">
                                </colgroup>
                                <thead class="sticky top-0">
                                <tr class="text-left bg-gray-200 [&>th]:p-2">
                                    <th>Naam</th>
                                    <th>Index</th>
                                    <th class="text-center">
                                        <p class="flex justify-center">
                                            <x-phosphor-plus-circle @click="openAdd = true"
                                                                    class="w-6 text-gray-500 hover:text-success"/>
                                        </p>
                                    </th>
                                </tr>

                                <!-- Add Form -->
                                <tr x-show="openAdd" @click.away="openAdd = false" class="bg-gray-100">
                                    <td class="text-left p-2">
                                        <x-input class="w-full" type="text" placeholder="Name"
                                                 wire:model="formRanking.name"/>
                                    </td>
                                    <td class="text-left p-2">
                                        <x-input class="w-full" type="number" placeholder="Index"
                                                 wire:model="formRanking.index"/>
                                    </td>
                                    <td>
                                        <div class="flex gap-1 justify-center text">
                                            <x-phosphor-check-bold @click="openAdd = false" wire:click="createRanking"
                                                                   class="w-5 text-gray-500 hover:text-black"/>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Edit Form -->
                                <tr x-show="openEdit" @click.away="openEdit = false" class="bg-gray-100">
                                    <td class="text-left p-2">
                                        <x-input class="w-full" type="text" placeholder="Name"
                                                 wire:model="formRanking.name"/>
                                    </td>
                                    <td class="text-left p-2">
                                        <x-input class="w-full" type="number" placeholder="Index"
                                                 wire:model="formRanking.index"/>
                                    </td>
                                    <td>
                                        <div class="flex gap-1 justify-center text">
                                            <x-phosphor-check-bold @click="openEdit = false"
                                                                   wire:click="updateRanking({{ $formRanking->id }})"
                                                                   class="w-5 text-gray-500 hover:text-black"/>
                                        </div>
                                    </td>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($rankings as $ranking)
                                    <tr class="border-t border-gray-300 [&>td]:p-2">
                                        <td>{{ $ranking->name }}</td>
                                        <td>{{ $ranking->player_index }}</td>
                                        <td>
                                            <div class="flex gap-1 justify-center">
                                                <x-phosphor-pencil-line-duotone
                                                    wire:click="editRanking({{ $ranking->id }})"
                                                    @click="openEdit = true"
                                                    class="w-5 text-gray-500 hover:text-black"/>
                                                <x-phosphor-trash-duotone class="w-5 text-gray-500 hover:text-error"
                                                                          wire:click="deleteRanking({{ $ranking->id }})"/>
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

