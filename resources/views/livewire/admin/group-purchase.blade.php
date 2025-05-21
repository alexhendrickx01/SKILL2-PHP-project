<!-- livewire.admin.group-purchase.blade.php -->
<div>
    <div class="overflow-x-auto">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="font-bold">Lijst gewenste aankopen</h3>
                <p>Hier worden de producten weergegeven die leden graag willen ontvangen.</p>
            </div>
        </div>

        <!-- Improved Modal Implementation -->
        @if($showModal2)
            <div class="fixed inset-0 z-50 overflow-auto bg-gray-800 bg-opacity-75 flex items-center justify-center">
                <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4">
                    <!-- Header -->
                    <div class="px-6 py-4 border-b flex justify-between items-center">
                        <h3 class="text-lg font-medium">Groepsaankoop</h3>
                        <button wire:click="$set('showModal2', false)" class="text-gray-500 hover:text-gray-700">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        @foreach($groupPurchases as $groupPurchase)
                            @php
                                $uniqueId = $groupPurchase->group_purchase_id . '_' . $groupPurchase->material_id;
                            @endphp

                            @if($groupPurchase->groupPurchase->id == $groupPurchaseId && $groupPurchase->paid == 0)
                                <div wire:key="modal-gp-{{ $loop->index }}-{{ $groupPurchase->user_id }}-{{ $uniqueId }}"
                                     class="bg-white shadow-sm rounded-lg mb-2">
                                    <button
                                        wire:click="$set('openedGroupPurchase', '{{ $uniqueId }}')"
                                        class="w-full text-left p-4 flex justify-between items-center hover:bg-gray-50"
                                    >
                                        <div>
                                            <p class="font-semibold">
                                                {{ $groupPurchase->user->first_name }} {{ $groupPurchase->user->last_name }}
                                            </p>
                                            <p class="text-sm text-gray-500">Deadline: {{ $groupPurchase->groupPurchase->deadline }}</p>
                                        </div>
                                        <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    @if($openedGroupPurchase === $uniqueId)
                                        <div class="p-4 border-t bg-gray-50">
                                            <div class="mb-4">
                                                <span class="font-medium">Beschrijving:</span>
                                                <p class="text-gray-700 w-full">{{ $groupPurchase->material->description }}</p>
                                            </div>

                                            <div class="flex gap-4">
                                                <div class="flex-1">
                                                    <span class="font-medium">Aantal:</span>
                                                    <p class="text-gray-700 w-full">{{ $groupPurchase->quantity }}</p>
                                                </div>
                                                <div class="flex-1">
                                                    <span class="font-medium">Prijs:</span>
                                                    <x-input
                                                        wire:model.defer="groupPurchaseForm.prices.{{ $uniqueId }}"
                                                        type="number"
                                                        min="0"
                                                        class="w-full mt-1"
                                                        wire:keydown.enter.prevent="setPrice({{ $groupPurchase->group_purchase_id }}, {{ $groupPurchase->material_id }})"
                                                    />
                                                    <p class="text-gray-700 w-full mt-2">&euro; {{ $groupPurchase->price }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach

                        <p class="text-left font-bold mt-4">
                            Totale prijs: {{ $total }} €
                        </p>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 border-t flex justify-center space-x-4">
                        <x-ttcw.form.button wire:click="$set('showModal2', false)" class="bg-secondary px-4 py-2 rounded">
                            Annuleren
                        </x-ttcw.form.button>
                        <x-ttcw.form.button wire:click="$set('showModal2', false)" class="bg-primary px-4  py-2 rounded">
                            Opslaan
                        </x-ttcw.form.button>
                    </div>
                </div>
            </div>
        @endif

        <table class="min-w-full border-collapse">
            <colgroup>
                <col class="w-1/5">
                <col class="w-1/5">
                <col class="w-1/5">
                <col class="w-1/5">
                <col class="w-1/5">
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
            @foreach($validPurchases as $firstPurchase)
                <tr class="border-b border-gray-200">
                    <td class="py-2 flex items-center gap-2">
                        <span class="p-2 hidden sm:block">
                            <!-- Replace Livewire avatar with static avatar -->
                            <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                            </div>
                        </span>
                        <div class="text-sm sm:text-base">
                            {{ $firstPurchase->user->first_name }} {{ $firstPurchase->user->last_name }}
                        </div>
                    </td>
                    <td class="py-2 text-sm sm:text-base">{{ $firstPurchase->material->description }}</td>
                    <td class="py-2 text-sm sm:text-base">{{ $firstPurchase->quantity }}</td>
                    <td class="py-2 text-sm sm:text-base">{{ $firstPurchase->groupPurchase->deadline }}</td>
                    <td class="py-2 text-right">
                        <x-ttcw.form.button
                            wire:click="openInfo({{ $firstPurchase->groupPurchase->id }})"
                            class="bg-secondary text-xs sm:text-sm"
                        >
                            Meer info
                        </x-ttcw.form.button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <h1 class="text-center font-bold my-5 text-3xl">Gekochte Aankopen</h1>
        <p class="text-center">Hier vind je een overzicht van reeds aangeschafte producten.</p>

        <div class="flex w-full flex-col gap-4 bg-gray-100 rounded-2xl p-3 overflow-hidden max-h-[500px] overflow-y-auto">
            <div class="overflow-hidden rounded-lg max-h-[500px] overflow-y-auto">
                @foreach($groupedPurchases as $groupId => $group)
                    <div x-data="{ isExpanded: false }" class="bg-white shadow-sm rounded-lg mb-2">
                        <div class="flex items-center justify-between p-4 cursor-pointer" x-on:click="isExpanded = !isExpanded">
                            <div class="flex items-center gap-3">
                                <div>
                                    <p class="font-semibold">{{ $group['firstPurchase']->user->first_name }} {{ $group['firstPurchase']->user->last_name }}</p>
                                    <p class="font-semibold text-gray-500">{{ $group['firstPurchase']->groupPurchase->deadline }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Prijs: &euro;{{ $group['firstPurchase']->price }}</p>
                            </div>
                        </div>

                        <div x-show="isExpanded" x-collapse class="p-4 border-t bg-gray-50">
                            @foreach($group['purchases'] as $index => $purchase)
                                <div class="flex justify-between items-center mb-2">
                                    <div class="w-1/5 flex items-center gap-2">
                                        <span class="p-2 hidden sm:block">
                                            <!-- Replace Livewire avatar with static avatar -->
                                            <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                            </div>
                                        </span>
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
                                            class="z-10"
                                            :checked="$purchase->paid == 1"
                                            wire:click="paid({{ $purchase->user_id }}, {{ $purchase->group_purchase_id }}, {{ $purchase->material_id }})"/>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
