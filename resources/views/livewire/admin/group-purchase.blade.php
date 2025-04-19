@php use Illuminate\Support\Carbon; @endphp
<div class="overflow-x-auto">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="font-bold">Lijst gewenste aankopen</h3>
            <p>Hier worden de producten weergegeven die leden graag willen ontvangen.</p>
        </div>
    </div>

    <div>
        <x-dialog-modal wire:model="showModal2">
            <x-slot name="title">
                groepsaankoop
            </x-slot>

            <x-slot name="content">
                @foreach($groupPurchases as $groupPurchase)
                    @if($groupPurchase->groupPurchase->id == $groupPurchaseId && $groupPurchase->paid == 0)
                        <div wire:key="{{$groupPurchase->user_id }}_{{ $groupPurchase->group_purchase_id }}_{{ $groupPurchase->material_id }}" x-data="{ isExpanded: false }" class="bg-white shadow-sm rounded-lg mb-2">
                            <div class="flex items-center justify-between p-4 cursor-pointer" x-on:click="isExpanded = !isExpanded">
                                <div class="flex items-center gap-3">
                                    <p class="font-semibold">{{ $groupPurchase->user->first_name }} {{ $groupPurchase->user->last_name }}</p>
                                </div>
                                <p class="font-semibold text-gray-800">Deadline: {{ $groupPurchase->groupPurchase->deadline }}</p>
                            </div>
                            <div x-show="isExpanded" x-collapse class="p-4 border-t bg-gray-50">
                                <x-label>Beschrijving</x-label>
                                <p class="text-gray-700 w-full">{{ $groupPurchase->material->description }}</p>

                                <div class="flex gap-4">
                                    <div class="flex-1">
                                        <x-label>Aantal</x-label>
                                        <p class="text-gray-700 w-full">{{ $groupPurchase->quantity }}</p>
                                    </div>
                                    <div class="flex-1">
                                        <x-label>Prijs</x-label>
                                        <x-input
                                            wire:model="price"
                                            wire:keydown.enter="savePrice( {{ $groupPurchase->group_purchase_id }}, {{ $groupPurchase->material_id }})"
                                            x-init="$el.focus()"
                                            type="number"
                                            min="0"
                                        />

                                        <p class="text-gray-700 w-full">&euro; {{$groupPurchase->price}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
                    <p class="text-left font-bold mt-4">
                        Totale prijs: {{ $total }} €
                    </p>
            </x-slot>

            <x-slot name="footer">
                <div class="flex flex-col items-center mx-auto">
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
    <p class="text-center">Hier vind je een overzicht van reeds aangeschafte producten.</p>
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
                                        <div class="w-1/5 text-center">
                                            <p class="text-gray-700">Terugbetaald:</p>
                                            <x-ttcw.form.toggle-switch
                                                color="custom"
                                                :checked="$purchase->paid == 1"
                                                wire:click="paid({{ $purchase->user_id }}, {{ $purchase->group_purchase_id }}, {{ $purchase->material_id }})"
                                            />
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
