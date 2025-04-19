<div class="flex items-start">
    <div class="w-4/5 p-4">
            <div>
                <p class="font-bold text-xl pb-2">Leden</p>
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
                {{-- toggle switch --}}
                <div class="flex items-center">
                    <span class="mr-2">Actief:</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <x-ttcw.form.toggle-switch color="custom" wire:model.live="showActive"/>
                    </label>
                </div>
                {{--Dropdown--}}
                <x-ttcw.form.select id="type"
                                    wire:model.live="type"
                                   class="block mt-1">
                    <option value="%">Alle Types</option>
                    @foreach($uniqueTypes as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->name }}
                        </option>
                    @endforeach
                </x-ttcw.form.select>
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
                            <th class="text-left">Naam</th>
                            <th>Email</th>
                            <th>Telefoonnummer</th>
                            <th>Actief</th>
                            <th>Type</th>
                            <th class="text-center flex justify-center">
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr wire:key="{{ $user->id }}"
                                class="border-t border-gray-300 [&>td]:p-2">
                                <td class="text-left font-semibold">{{$user->name}}</td>
                                <td>
                                    {{$user->email}}
                                </td>
                                <td>
                                    {{$user->telephone_number}}
                                </td>
                                <td>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <x-ttcw.form.toggle-switch color="custom" :checked="$user->active"  unchecked
                                        wire:click="toggleActive({{ $user->id  }})"/>
                                    </label>
                                </td>
                                <td>
                                    {{$user->type_name}}
                                </td>
                                <td>
                                    <div class="flex gap-1 justify-center">
                                        <x-phosphor-pencil-line-duotone
                                            wire:click="editUser({{ $user->id }})"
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

    <div class="w-1/5 p-4">
        <div>
            <p class="font-bold text-xl pb-2">Type</p>
            <p class="text-xl font-medium mb-2" style="visibility: hidden">Filters</p>
            <div class="py-4" style="visibility: hidden; height: 76px;">
            </div>
        </div>
            <x-ttcw.section>
                <!-- Scrollbare container toegevoegd rondom de tabel -->
                <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                    <table class="w-full">
                        <colgroup>
                            <col class="w-max">
                            <col class="w-16">
                        </colgroup>
                        <thead class="sticky top-0">
                        <tr class="text-left bg-gray-200 [&>th]:p-2">
                            <th>Naam</th>
                            <th class="text-center">
                                    <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success "
                                                            wire:click="newType()"/>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($uniqueTypes as $type)
                            <tr class="border-t border-gray-300 [&>td]:p-2">
                                <td>{{ $type->name }}</td>
                                <td>
                                    <div class="flex gap-1 justify-center">
                                        <x-phosphor-pencil-line-duotone class="w-5 text-gray-500 hover:text-black"
                                                                        wire:click="editType({{ $type->id }})"/>
                                        <x-phosphor-trash-duotone class="w-5 text-gray-500 hover:text-error"
                                                                  wire:click="deleteType({{ $type->id }})"/>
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
            <h2>{{ is_null($form->id) ? 'New user' : 'Edit user' }}</h2>
            <p>{{ $form->id }}</p>
        </x-slot>
        <x-slot name="content">
            {{-- show only if $form->id is empty --}}
            {{--
            @if(!$form->id)
                <div class="flex  gap-4 ">
                    <div class="flex-1">
                        <x-label for="first_name" value="Voornaam"/>
                        <x-input wire:model="form.first_name" id="first_name" class="block mt-1 w-full "/>
                    </div>
                    <div class="flex-1">
                        <x-label for="last_name" value="Famillienaam"/>
                        <x-input wire:model="form.last_name" id="last_name" class="block mt-1 w-full "/>
                    </div>
                </div>
            @endif--}}
                {{-- Email field (full width)--}}
                <div class="mt-4">
                    <x-label for="email" value="email"/>
                    <x-input wire:model="form.email" id="email" type="email" class="block mt-1 w-full "/>
                </div>
                {{-- Phone Number & type on sam line --}}
                <div class="flex gap-4 mt-4">
                    <div class="flex-1">
                        <x-label for="Telefoonnummer" value="Telefoonnummer"/>
                        <x-input wire:model="form.telephone_number" id="Telefoonnummer" class="block mt-1 w-full" />
                    </div>
                    <div class="flex-1">
                        <x-label for="type_id" value="Type" />
                        <x-ttcw.form.select wire:model="form.type_id" id="type_id" class="block mt-1 w-full">
                            <option value="">Selecteer een type</option>
                            @foreach($uniqueTypes as $type_id)
                                <option value="{{ $type_id->id }}">{{ $type_id->name }}</option>
                            @endforeach
                        </x-ttcw.form.select>
                    </div>
                </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button @click="$wire.showModal = false">Cancel</x-secondary-button>
            @if(is_null($form->id))
            <x-ttcw.form.button color="success"
                                wire:click="createUser()"
                               class="ml-2">Save
            </x-ttcw.form.button>
            @else
                <x-ttcw.form.button color="info"
                                   wire:click="updateUser({{ $form->id }})"
                                   class="ml-2">Save changes
                </x-ttcw.form.button>
            @endif
        </x-slot>
    </x-dialog-modal>
    {{-- Modal for types --}}
    <x-dialog-modal id="showTypeModal" wire:model.live="showTypeModal">
        <x-slot name="title">
            <h2>{{ is_null($typeform->id) ? 'New Type' : 'Edit Type' }}</h2>
        </x-slot>
        <x-slot name="content">
            <div class="mt-4">
                <x-label for="name" value="Name"/>
                <x-input wire:model="typeform.name" id="name" class="block mt-1 w-full"/>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button @click="$wire.showTypeModal = false">Cancel</x-secondary-button>
            @if(is_null($typeform->id))
                <x-ttcw.form.button color="success" wire:click="createType()" class="ml-2">Save</x-ttcw.form.button>
            @else
                <x-ttcw.form.button color="info" wire:click="updateType({{ $typeform->id }})" class="ml-2">Save changes</x-ttcw.form.button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
