<div class="p-6 bg-gray-100 min-h-screen">
    {{-- Youssouf Nait Salah - r1011105 --}}
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Seizoensinschrijvingen</h2>
        <p class="text-gray-600 text-sm max-w-2xl">
            Bekijk hier alle voorbije en actieve seizoenen van TTC Westel. Voor actieve seizoenen kan je je meteen inschrijven.
        </p>
    </div>

    <div class="space-y-4 mt-8">
        @forelse($seasons as $season)
            <div x-data="{ open: false }"
                 x-on:close-season-panels.window="open = false"
                 class="rounded-lg overflow-hidden shadow transition">
            @php
                    $bgClass = $season->active ? 'bg-green-100' : 'bg-gray-300';
                @endphp

                <div class="flex justify-between items-center {{ $bgClass }} p-6 cursor-pointer"
                     @click="open = !open">
                    <div class="flex items-center space-x-4">
                        <div>
                        </div>
                        <div class="font-bold text-lg">
                            Seizoen - {{ $season->year }}
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <span class="text-white text-sm px-3 py-1 rounded-full {{ $season->active ? 'bg-green-500' : 'bg-gray-500' }}">
                            @if($season->active)
                                {{ in_array($season->id, $alreadyRegisteredSeasons) ? 'Actief Seizoen (Ingeschreven)' : 'Actief Seizoen (Niet ingeschreven)' }}
                            @else
                                Verlopen
                            @endif
                        </span>

                        <button type="button" class="focus:outline-none">
                            <span :class="open ? 'rotate-180' : ''" class="transform transition-transform">▼</span>
                        </button>
                    </div>

                </div>

                <div x-show="open" x-collapse class="bg-white border-t">
                    <div class="p-6 space-y-4">
                        @if($season->active)
                            @if(!in_array($season->id, $alreadyRegisteredSeasons))
                            <div>
                                    <label class="block font-semibold text-gray-700">Type lidmaatschap</label>
                                    <x-ttcw.form.select id="type"
                                                        wire:model="type" class="mt-1 p-2 w-60 border rounded">
                                        <option value="" selected>Selecteer</option>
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
                                <div class="bg-green-100 p-4 rounded-lg shadow-md flex items-center space-x-4">
                                    <x-heroicon-o-calendar class="text-green-600 w-6 h-6" />
                                    <div class="text-gray-700">
                                        <p class="font-semibold">Je bent ingeschreven voor dit seizoen:</p>
                                        <p class="text-sm flex items-center gap-1">
                                            <x-heroicon-o-calendar class="text-gray-500 w-4 h-4" />
                                            Seizoen: <span class="font-medium">{{ $season->year }}</span>
                                        </p>
                                        <p class="text-sm flex items-center gap-1">
                                            <x-heroicon-o-clock class="text-gray-500 w-4 h-4" />
                                            Startdatum: <span class="font-medium">{{ $season->startDate }}</span>
                                        </p>
                                        <p class="text-sm flex items-center gap-1">
                                            <x-heroicon-o-clock class="text-gray-500 w-4 h-4" />
                                            Einddatum: <span class="font-medium">{{ $season->endDate }}</span>
                                        </p>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="bg-gray-200 p-4 rounded-lg shadow-md flex items-center space-x-4">
                                <x-heroicon-o-lock-closed class="text-gray-600 w-6 h-6" />
                                <div class="text-gray-700">
                                    <p class="font-semibold">Seizoen - {{ $season->year }}</p>
                                    <span class="bg-gray-500 text-white text-xs px-3 py-1 rounded-full">Verlopen</span>
                                    <p class="text-sm text-gray-600 mt-2 flex items-center gap-1">
                                        <x-heroicon-o-information-circle class="text-gray-500 w-4 h-4" />
                                        Dit seizoen is verlopen.
                                    </p>
                                </div>
                            </div>

                        @endif
                    </div>
                </div>

            </div>
        @empty
            <div class="p-4 bg-white rounded-lg shadow">No seasons found.</div>
        @endforelse
            <div class="mt-8">
                {{ $seasons->links() }}
            </div>
    </div>
</div>
