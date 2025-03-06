<div>
    <div wire:loading.remove>
        <x-tmk.section class="my-2" wire:click="$refresh()">
            <p class="font-bold italic">{{ $author }}</p>
            <p>{{ $quote }}</p>
        </x-tmk.section>
    </div>
    <div wire:loading>
        <x-tmk.preloader class="my-2 border border-sky-700 bg-sky-200">
            Loading quote...
        </x-tmk.preloader>
    </div>
</div>
