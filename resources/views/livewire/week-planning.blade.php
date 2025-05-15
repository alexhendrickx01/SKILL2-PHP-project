{{--Senne Fabri - R0987051--}}
<div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <!-- Linkerkant: titel en datums -->
        <div class="flex flex-wrap items-center gap-2">
            <div class="flex items-center">
                <x-heroicon-c-calendar-days class="h-5 sm:h-6 me-1"/>
                <h2 class="text-lg sm:text-xl font-bold">Weekplanning</h2>
            </div>
            <div class="text-sm text-gray-600">
                {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}
            </div>
        </div>

        <!-- Rechterkant: knoppen -->
        <div class="flex flex-wrap gap-2 text-sm w-full sm:w-auto">
            <x-ttcw.form.button class="flex-1 sm:flex-none justify-center" color="secondary" wire:click="previousWeek">&lt; Vorige week</x-ttcw.form.button>
            <x-ttcw.form.button class="flex-1 sm:flex-none justify-center" color="secondary" wire:click="nextWeek">Volgende week &gt;</x-ttcw.form.button>
        </div>
    </div>

    <!-- Dagen weergave - responsieve grid met verschillende layouts per schermgrootte -->
    <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-3 md:grid-cols-7 gap-3">
        @foreach($currentWeek as $dag)
            <div class="p-3 border rounded-lg {{ $dag['training'] !== 'Geen Training' ? 'border-secondary bg-secondary-light' : 'border-gray-200' }} transition-all hover:shadow-md">
                <div class="flex flex-col h-full">
                    <div class="text-center">
                        <p class="font-bold text-base sm:text-lg">{{ $dag['datum'] }}</p>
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
