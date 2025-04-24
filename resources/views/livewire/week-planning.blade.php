<div class="bg-white p-6 rounded-xl shadow-md">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold">Weekplanning - {{ $startDate->format('d/m/Y') }}</h2>
        <div class="space-x-4 text-sm text-gray-500">
            <button wire:click="previousWeek" class="hover:underline">&lt; Vorige week</button>
            <button wire:click="nextWeek" class="hover:underline">Volgende week &gt;</button>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-7 text-center gap-4">
        @foreach($currentWeek as $dag)
            <div>
                <p class="font-bold mb-2">{{ $dag['datum'] }}</p>
                <p>{{ $dag['dag'] }}</p>
                <p>{{ $dag['training'] }}</p>
            </div>
        @endforeach
    </div>
</div>
