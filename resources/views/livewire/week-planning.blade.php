{{--Senne Fabri - R0987051--}}
<div class="bg-white p-6 rounded-xl shadow-md">
    <div class="flex items-center justify-between mb-4">
        <!-- Linkerkant: titel en datums -->
        <div class="flex items-center">
            <x-heroicon-c-calendar-days class="h-6 me-1"/>
            <h2 class="text-xl font-bold me-4">Weekplanning</h2>
            <div class="text-sm text-gray-600">
                {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}
            </div>
        </div>

        <!-- Rechterkant: knoppen -->
        <div class="space-x-4 text-sm">
            <x-ttcw.form.button color="secondary" wire:click="previousWeek">&lt; Vorige week</x-ttcw.form.button>
            <x-ttcw.form.button color="secondary" wire:click="nextWeek">Volgende week &gt;</x-ttcw.form.button>
        </div>
    </div>


    <div class="grid grid-cols-2 md:grid-cols-7 gap-3">
        @foreach($currentWeek as $dag)
            <div class="p-3 border rounded-lg {{ $dag['training'] !== 'Geen Training' ? 'border-secondary bg-secondary-light' : 'border-gray-200' }} transition-all hover:shadow-md">
                <div class="flex flex-col h-full">
                    <div class="text-center">
                        <p class="font-bold text-lg">{{ $dag['datum'] }}</p>
                        <p class="text-sm text-gray-600">{{ $dag['dag'] }}</p>
                    </div>

                    <div class="mt-auto text-center pt-2">
                        @if($dag['training'] !== 'Geen Training')
                            <p class="text-secondary font-semibold">{{ $dag['training'] }}</p>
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
