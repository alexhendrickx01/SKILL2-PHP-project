{{--Alex Hendrickx - r0892196--}}
<div class="flex items-start">
    <div class="w-4/5 p-4">
        <div>
            <p class="font-bold text-xl">Tegenstanders</p>
            <p class="text-lg font-medium">Datum competitie</p>
        </div>
        <div class="flex gap-4 pb-4">
            {{--Filters hier--}}
            <!-- Search Bar -->
            <div class=" w-full">
                <div class="inset-y-0 flex items-center">
                    <x-ttcw.form.search
                        id="filter"
                        placeholder="Filter tegenstander"
                        wire:model.live.debounce.500ms="search"
                        class="md:w-[12rem]"
                    />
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
                            <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success cursor-pointer"
                                                    wire:click="newOpponent()"/>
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
                                    <x-phosphor-pencil-line-duotone class="w-5 text-gray-500 hover:text-black cursor-pointer" wire:click="editPlayWeekTeam({{ $opponent->id }})"/>

                                </div>
                            </td>
                            <td>
                                <div
                                    wire:click="deleteOpponent({{ $opponent->id }})"
                                    class="flex gap-1 justify-end">
                                    <x-phosphor-trash-duotone class="w-5 text-gray-500 hover:text-error cursor-pointer"/>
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
            <h2>{{ is_null($form->id) ? 'Nieuwe tegenstander' : 'Bewerk tegenstander' }}</h2>
        </x-slot>
        <x-slot name="content">
            <div class="flex gap-4 mt-4">
                <div class="flex-1">
                    <x-label for="opponent_id" value="Tegenstander" />
                    <x-ttcw.form.select wire:model.live="form.opponent_id" id="opponent_id" class="block mt-1 w-full">
                        <option value="">Selecteer een tegenstander</option>
                        @foreach($uniqueOpponents as $opponent)
                            <option value="{{ $opponent->opponent_id }}">{{ $opponent->opponent->name }}</option>
                        @endforeach
                    </x-ttcw.form.select>
                </div>
                <div class="flex-1">
                    <x-label for="team_id" value="Team" />
                    <x-ttcw.form.select wire:model.live="form.team_id" id="team_id" class="block mt-1 w-full">
                        <option value="">Selecteer een team</option>
                        @foreach($uniqueTeams as $opponent)
                            <option value="{{ $opponent->team_id }}">{{ $opponent->team->name }}</option>
                        @endforeach
                    </x-ttcw.form.select>
                </div>
            </div>
            {{-- Phone Number & type on sam line --}}
            <div class="flex gap-4 mt-4">
                <div class="flex-1">
                    <x-label for="playday" value="Speeldag"/>
                    <x-input id="playday" type="date"
                             wire:model.defer="form.play_day"
                             class="block mt-1 w-full" />
                </div>
                <div class="flex-1">
                    <x-label for="playhour" value="Speeluur"/>
                    <x-input id="playhour" type="time"
                             wire:model.defer="form.play_hour"
                             class="block mt-1 w-full" />
                </div>
            </div>
            {{-- Thuiswedstrijd checkbox --}}
            @if (!$form->id)
                <div class="flex-1 mt-4">
                    <label for="home" class="flex items-center space-x-2">
                        <x-checkbox id="home" wire:model.live="form.home" />
                        <span>Thuiswedstrijd?</span>
                    </label>
                </div>
            @endif

        </x-slot>
        <x-slot name="footer">
            <x-secondary-button @click="$wire.showModal = false">Annuleren</x-secondary-button>

            @if (!$form->id)
                <x-ttcw.form.button color="success" wire:click="createOpponent()" class="ml-2">Opslaan</x-ttcw.form.button>
            @else
                <x-ttcw.form.button color="primary_filled" wire:click="updatePlayWeekTeam({{ $form->id }})" class="ml-2">Wijzigingen opslaan</x-ttcw.form.button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
