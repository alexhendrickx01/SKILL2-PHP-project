<div>
    @if($showPopup)
        <div class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-75">
            <div class="bg-white p-6 rounded-lg shadow-lg w-1/3">
                <h2 class="text-2xl font-bold mb-4">Registratie voltooid</h2>
                <p>Uw registratie is succesvol voltooid.</p>
                <div class="mt-4 flex justify-end">
                    <button type="button" wire:click="$set('showPopup', false)" class="bg-primary text-white py-2 px-4 rounded">Sluiten</button>
                </div>
            </div>
        </div>
    @endif
</div>
