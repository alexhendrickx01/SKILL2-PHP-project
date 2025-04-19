@php use Illuminate\Support\Carbon; @endphp
<div class="overflow-x-auto">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="font-bold">Gewenste aankopen</h3>
            <p>Hier kan je producten bekijken die gewenst worden door andere leden.</p>
        </div>
        <x-ttcw.form.button class="bg-green-600" wire:click="newGroupPurchase"><x-phosphor-plus class="size-5 text-black"/> <span class="text-black">Nieuw</span></x-ttcw.form.button>
    </div>
    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            Product Toevoegen
        </x-slot>
        <x-slot name="content">
            <x-ttcw.error-bag />
            <x-label>Deadline</x-label>
            <x-input wire:model="groupPurchaseForm.deadline" type="date" placeholder="Deadline" class="w-full"/>
            <div class="bg-gray-100 rounded p-3 mt-4">
            <x-label>Beschrijving</x-label>
            <x-input wire:model="groupPurchaseForm.description" type="text" placeholder="Schrijf hier de beschrijving" class="w-full"/>
            <x-label>Aantal</x-label>
            <x-input wire:model="groupPurchaseForm.quantity" type="number" min="0" placeholder="Hoeveel wil je er" class="w-full"/>
            </div>
        </x-slot>
        <x-slot name="footer">
            <div class="flex  mx-auto">
                <div>
                    <x-ttcw.form.button class="bg-secondary m-4" wire:click="showModal = false">Annuleren</x-ttcw.form.button>
                    <x-ttcw.form.button class="bg-primary m-4" wire:click="createGroupPurchase()">Opslaan</x-ttcw.form.button>
                </div>
            </div>
        </x-slot>
    </x-dialog-modal>

    <div x-data="{ showForm: false }">
        <x-dialog-modal wire:model="showModal2">
            <x-slot name="title">
                Meer informatie over de groepsaankoop
            </x-slot>

            <x-slot name="content">
                <table class="min-w-full border-collapse">
                    <thead class="border-b border-gray-300">
                    <tr class="text-left">
                        <th class="py-5">Naam</th>
                        <th>Materiaal</th>
                        <th>Aantal</th>
                        <th>Deadline</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($groupPurchases as $groupPurchase)
                        @if( $groupPurchase->groupPurchase->id == $groupPurchaseId)
                            <tr class="border-b border-gray-200">
                                <td class="py-2">{{$groupPurchase->first_name}} {{$groupPurchase->last_name}}</td>
                                <td class="py-2">{{$groupPurchase->material_description}}</td>
                                <td class="py-2">{{$groupPurchase->quantity}}</td>
                                <td class="py-2">{{$groupPurchase->deadline}}</td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
                <div x-show="showForm" class="p-4 border-t bg-gray-50">
                    <x-ttcw.error-bag />
                    <div class="bg-gray-100 rounded p-3 mt-4">
                        <x-label>Beschrijving</x-label>
                        <x-input wire:model="groupPurchaseForm.description" type="text" placeholder="Schrijf hier de beschrijving" class="w-full" />
                        <x-label>Aantal</x-label>
                        <x-input wire:model="groupPurchaseForm.quantity" type="number" min="0" placeholder="Hoeveel wil je er" class="w-full" />
                    <x-ttcw.form.button class="bg-primary m-4" wire:click="addMaterial($wire.groupPurchaseId)">Toevoegen</x-ttcw.form.button>
                    </div>
                </div>
            </x-slot>

            <x-slot name="footer">
                <div class="flex flex-col items-center mx-auto">
                    <button @click="showForm = !showForm" class="rounded-full bg-red-600 p-3">
                        <x-phosphor-plus class="size-6" />
                    </button>
                    <div class="flex flex-row gap-4">
                        <x-ttcw.form.button class="bg-secondary m-4" wire:click="showModal2 = false">Annuleren</x-ttcw.form.button>
                        <x-ttcw.form.button class="bg-primary m-4" wire:click="showModal2 = false">Opslaan</x-ttcw.form.button>
                    </div>
                </div>
            </x-slot>
        </x-dialog-modal>
    </div>



    <table class="min-w-full border-collapse">
        <colgroup>
            <col style="width: 20%;">
            <col style="width: 30%;">
            <col style="width: 15%;">
            <col style="width: 20%;">
            <col style="width: 15%;">
        </colgroup>

        <thead class="border-b border-gray-300">
        <tr class="text-left">
            <x-ttcw.table.sortable-header class="py-5" wire:click="resort('users.first_name')" :sortColumn="$sortColumn" :sortOrder="$sortOrder">
                Naam
            </x-ttcw.table.sortable-header>
            <x-ttcw.table.sortable-header wire:click="resort('material_description')" :sortColumn="$sortColumn" :sortOrder="$sortOrder">
                Materiaal
            </x-ttcw.table.sortable-header>
            <x-ttcw.table.sortable-header wire:click="resort('quantity')" :sortColumn="$sortColumn" :sortOrder="$sortOrder">
                Aantal
            </x-ttcw.table.sortable-header>
            <x-ttcw.table.sortable-header wire:click="resort('group_purchases.deadline')" :sortColumn="$sortColumn" :sortOrder="$sortOrder">
                Deadline
            </x-ttcw.table.sortable-header>
            <th class="px-4 py-2"></th>
        </tr>
        </thead>
        <tbody>
        @foreach($groupPurchases->groupBy('groupPurchase.id') as $groupPurchaseGroup)
            @php $firstPurchase = $groupPurchaseGroup->first(); @endphp
            @if(Carbon::today()->lt(Carbon::parse($firstPurchase->groupPurchase->deadline)))
                <tr class="border-b border-gray-200">
                    <td class="py-2 flex items-center gap-2">
                        <span class="p-2 hidden sm:block"> @livewire('partials.avatar')</span>
                        <div class="text-sm sm:text-base">
                            {{$firstPurchase->user->first_name}} {{$firstPurchase->user->last_name}}
                        </div>
                    </td>
                    <td class="py-2 text-sm sm:text-base">{{$firstPurchase->material->description}}</td>
                    <td class="py-2 text-sm sm:text-base">{{$firstPurchase->quantity}}</td>
                    <td class="py-2 text-sm sm:text-base">{{$firstPurchase->groupPurchase->deadline}}</td>
                    <td class="py-2 text-right">
                        <x-ttcw.form.button class="bg-secondary text-xs sm:text-sm" wire:click="openInfo({{$firstPurchase->groupPurchase->id}})">Meer info</x-ttcw.form.button>
                    </td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
    <h1 class="text-center font-bold my-5 text-3xl">Gekochte Aankopen</h1>
    <div class="flex w-full flex-col gap-4 bg-gray-100 rounded-2xl p-3 overflow-hidden max-h-[500px] overflow-y-auto">
        <div class="overflow-hidden rounded-lg max-h-[500px] overflow-y-auto">
            @foreach($groupPurchases->groupBy('groupPurchase.id') as $groupPurchaseGroup)
                @php $firstPurchase = $groupPurchaseGroup->first(); @endphp
                @if($firstPurchase->price != null)
                    <div x-data="{ isExpanded: false }" class="bg-white shadow-sm rounded-lg mb-2">
                        <div class="flex items-center justify-between p-4 cursor-pointer" x-on:click="isExpanded = !isExpanded">
                            <div class="flex items-center gap-3">
                                <div>
                                    <p class="font-semibold">{{ $firstPurchase->user->first_name }} {{ $firstPurchase->user->last_name }}</p>
                                    <p class="font-semibold text-gray-500">{{ $firstPurchase->groupPurchase->deadline }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Prijs: &euro;{{ number_format($firstPurchase->price, 2) }}</p>
                            </div>
                        </div>

                        <div x-show="isExpanded" x-collapse class="p-4 border-t bg-gray-50">
                            @foreach($groupPurchaseGroup as $purchase)
                                @if($purchase->price != null)
                                    <div class="flex justify-between items-center mb-2">
                                        <div class="w-1/5 flex items-center gap-2">
                                            <span class="p-2 hidden sm:block">@livewire('partials.avatar')</span>
                                            <p class="text-gray-700">{{ $purchase->user->first_name }} {{ $purchase->user->last_name }}</p>
                                        </div>
                                        <div class="w-1/5">
                                            <p class="text-gray-700">{{ $purchase->material->description }}</p>
                                        </div>
                                        <div class="w-1/5">
                                            <p class="text-gray-700">Aantal: {{ $purchase->quantity }}</p>
                                        </div>
                                        <div class="w-1/5">
                                            <p class="font-semibold text-gray-800">Prijs: {{ $purchase->price }} &euro;</p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
