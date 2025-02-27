<x-t-t-c-westel-layout>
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

        <div class="space-y-4">
            @php
                $registrations = [
                    ['season' => '2025', 'status' => 'Not registered', 'remark' => 'Opmerking van Jef', 'amount' => '€0.00'],
                    ['season' => '2024', 'status' => 'Registered'],
                    ['season' => '2023', 'status' => 'Registered (Expired)'],
                    ['season' => '2022', 'status' => 'Registered (Expired)'],
                ];
            @endphp

            @forelse($registrations as $registration)
                <div x-data="{ open: false }" class="rounded-lg overflow-hidden shadow transition">

                    {{-- Determine card background based on status --}}
                    @php
                        $bgClass = match($registration['status']) {
                            'Registered' => 'bg-[#C7FFC5]',
                            'Not registered' => 'bg-[#FFC4C4]',
                            default => 'bg-gray-300'
                        };
                    @endphp

                    {{-- Header section with status and dropdown toggle --}}
                    <div class="flex justify-between items-center {{ $bgClass }} p-6 cursor-pointer"
                         @click="open = !open">

                        <div class="flex items-center space-x-4">
                            <div class="text-2xl">
                                <i class="fa-solid fa-table-tennis-paddle-ball" style="color: #000000;"></i>
                            </div>
                            <div class="font-bold text-lg">
                                Registration Season - 01/01/{{ $registration['season'] }} ➔ 31/12/{{ $registration['season'] }}
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            @if($registration['status'] === 'Registered')
                                <span class="bg-green-500 text-white text-sm px-3 py-1 rounded-full">Registered</span>
                            @elseif($registration['status'] === 'Not registered')
                                <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full">Not registered</span>
                            @else
                                <span class="bg-gray-500 text-white text-sm px-3 py-1 rounded-full">Season Expired</span>
                            @endif

                            <button type="button" class="focus:outline-none">
                                <span :class="open ? 'rotate-180' : ''" class="transform transition-transform">▼</span>
                            </button>
                        </div>
                    </div>

                    {{-- Details section - only "Not registered" gets the form --}}
                    <div x-show="open" x-collapse class="bg-white border-t">
                        <div class="p-6 space-y-4">
                            @if($registration['status'] === 'Not registered')
                                {{-- Membership Type --}}
                                <div>
                                    <label class="block font-semibold text-gray-700">Type lidmaatschap</label>
                                    <select class="mt-1 p-2 w-48 border rounded">
                                        <option value="" disabled selected>Selecteer</option>
                                        <option>Competitief</option>
                                        <option>Recreatief</option>
                                        <option>Reservecompetitie</option>
                                    </select>
                                </div>

                                {{-- Remark --}}
                                <div>
                                    <label class="block font-semibold text-gray-700">{{ $registration['remark'] }}</label>
                                    <textarea class="mt-1 p-2 w-full border rounded h-24" placeholder="Schrijf hier een opmerking..."></textarea>
                                </div>

                                {{-- Payment Info --}}
                                <div class="border-t pt-2 text-gray-700 font-semibold">
                                    Te betalen bedrag: <span class="font-bold">{{ $registration['amount'] }}</span>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="flex justify-end space-x-2">
                                    <button class="bg-red-500 text-white px-4 py-2 rounded">Opslaan</button>
                                    <button type="button" class="border border-red-500 text-red-500 px-4 py-2 rounded" @click="open = false">Annuleren</button>
                                </div>
                            @else
                                {{-- For Registered/Expired just some placeholder text --}}
                                <p class="text-gray-700">
                                    Details for season {{ $registration['season'] }}. Here you could add more information about payments, training schedules, etc.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-4 bg-white rounded-lg shadow">No registrations found.</div>
            @endforelse
        </div>
    </div>
</x-t-t-c-westel-layout>
