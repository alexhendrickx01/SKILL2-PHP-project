<div class="p-6 bg-gray-100 min-h-screen">
    <h2 class="text-3xl font-bold mb-4">Filters</h2>

    <div class="flex space-x-4 items-end mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">From</label>
            <input type="date" class="mt-1 p-2 border rounded w-48">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">To</label>
            <input type="date" class="mt-1 p-2 border rounded w-48">
        </div>
        <button class="p-2 bg-black text-white rounded">Search</button>
    </div>

    <div class="space-y-4 mt-8">
        @forelse($seasons as $season)
            <div x-data="{ open: false }" class="rounded-lg overflow-hidden shadow transition">
                @php
                    $bgClass = $season->active ? 'bg-green-100' : 'bg-gray-300';
                @endphp

                <div class="flex justify-between items-center {{ $bgClass }} p-6 cursor-pointer"
                     @click="open = !open">
                    <div class="flex items-center space-x-4">
                        <div class="text-2xl">
                            <i class="fa-solid fa-table-tennis-paddle-ball" style="color: #000000;"></i>
                        </div>
                        <div class="font-bold text-lg">
                            Seizoen - {{ $season->year }}
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <span class="text-white text-sm px-3 py-1 rounded-full {{ $season->active ? 'bg-green-500' : 'bg-gray-500' }}">
                            {{ $season->active ? 'Actief Seizoen' : 'Verlopen' }}
                        </span>

                        <button type="button" class="focus:outline-none">
                            <span :class="open ? 'rotate-180' : ''" class="transform transition-transform">▼</span>
                        </button>
                    </div>
                </div>

                <div x-show="open" x-collapse class="bg-white border-t">
                    <div class="p-6 space-y-4">
                        @if($season->active)
                            @if(!$alreadyRegistered)
                                <div>
                                    <label class="block font-semibold text-gray-700">Type lidmaatschap</label>
                                    <x-ttcw.form.select id="type"
                                                        wire:model="type" class="mt-1 p-2 w-48 border rounded">
                                        <option value="" selected disabled>Selecteer</option>
                                        @foreach($seasonTypes as $type)
                                            <option value="{{ $type->id }}">
                                                {{ $type->name }} - €{{ $prices[$type->id]->price ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </x-ttcw.form.select>
                                </div>

                                <div>
                                    <label class="block font-semibold text-gray-700">Opmerkingen</label>
                                    <x-ttcw.form.textarea wire:model="remarks" class="mt-1 p-2 w-full border rounded h-24" placeholder="Schrijf hier een opmerking..."></x-ttcw.form.textarea>
                                </div>
                                <div class="flex justify-end space-x-2">
                                    <button wire:click="register" class="bg-red-500 text-white px-4 py-2 rounded">Opslaan</button>
                                    <button type="button" class="border border-red-500 text-red-500 px-4 py-2 rounded" @click="open = false">Annuleren</button>
                                </div>
                            @else
                                <p class="text-gray-700">
                                    Je bent al geregistreerd voor een actieve seizoen. Je kunt je niet opnieuw inschrijven.
                                </p>
                            @endif
                        @else
                            <p class="text-gray-700">
                                Dit seizoen is inactief. Je kunt je hier niet voor inschrijven.
                            </p>
                        @endif
                    </div>
                </div>

            </div>
        @empty
            <div class="p-4 bg-white rounded-lg shadow">No seasons found.</div>
        @endforelse
    </div>
</div>
