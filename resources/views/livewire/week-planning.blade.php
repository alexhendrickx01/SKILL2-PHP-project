<div class="bg-white p-6 rounded-xl shadow-md">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold">Weekplanning</h2>
        <div class="text-sm text-gray-600">
            {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}
        </div>
        <div class="space-x-4 text-sm">
            <button wire:click="previousWeek" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-md transition">&lt; Vorige week</button>
            <button wire:click="nextWeek" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-md transition">Volgende week &gt;</button>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-7 gap-3">
        @foreach($currentWeek as $dag)
            <div class="p-3 border rounded-lg {{ $dag['training'] !== 'Geen Training' ? 'border-green-500 bg-green-50' : 'border-gray-200' }} transition-all hover:shadow-md">
                <div class="flex flex-col h-full">
                    <div class="text-center">
                        <p class="font-bold text-lg">{{ $dag['datum'] }}</p>
                        <p class="text-sm text-gray-600">{{ $dag['dag'] }}</p>
                    </div>

                    <div class="mt-auto text-center pt-2">
                        @if($dag['training'] !== 'Geen Training')
                            <p class="text-green-600 font-semibold">{{ $dag['training'] }}</p>
                            @if($dag['tijd'])
                                <p class="text-sm text-gray-600">{{ $dag['tijd'] }} uur</p>
                            @endif
                        @else
                            <p class="text-gray-500">{{ $dag['training'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
