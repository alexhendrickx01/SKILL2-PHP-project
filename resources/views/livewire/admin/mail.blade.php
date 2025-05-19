<div class="flex justify-center mt-8">
    {{-- Youssouf Nait Salah - r1011105 --}}
    <div class="w-3/4 p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Mails Beheren</h1>
            <x-ttcw.form.button color="success" wire:click="newMail">Mail Aanmaken</x-ttcw.form.button>
        </div>

        <div class="overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
            <table class="min-w-full text-sm text-left text-black border">
                <thead class="bg-gray-100 text-gray-700 uppercase">
                <tr class="bg-gray-200 rounded-2xl">
                    <th class="px-4 py-2">Naam</th>
                    <th class="px-4 py-2">Onderwerp</th>
                    <th class="px-4 py-2 text-center">Acties</th>
                </tr>
                </thead>
                <tbody>
                @foreach($mails as $mail)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $mail->name }}</td>
                        <td class="px-4 py-2">{{ $mail->subject }}</td>
                        <td class="px-4 py-2 text-center">
                            <div class="flex justify-center gap-4">
                                <x-phosphor-pencil-line-duotone class="w-5 h-5 cursor-pointer" wire:click="edit({{ $mail->id }})" />
                                <x-phosphor-trash-duotone class="w-5 h-5 cursor-pointer" wire:click="delete({{ $mail->id }})" />
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $mails->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <x-dialog-modal id="mailModal" wire:model="showModal">
        <x-slot name="title">
            <h2 class="text-xl font-semibold">
                {{ $form && $form->id ? 'Mail Bewerken' : 'Nieuwe Mail' }}
            </h2>
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="name" value="Naam" />
                    <x-input wire:model="form.name" id="name" class="block mt-1 w-full" />
                </div>

                <div>
                    <x-label for="subject" value="Onderwerp" />
                    <x-input wire:model="form.subject" id="subject" class="block mt-1 w-full" />
                </div>

                <div>
                    <x-label for="content" value="Inhoud" />
                    <x-ttcw.form.textarea wire:model="form.content" id="content" class="block mt-1 w-full h-80" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showModal', false)">Annuleren</x-secondary-button>
            @if(is_null($form->id))
                <x-ttcw.form.button color="success" wire:click="createMail()">Opslaan</x-ttcw.form.button>
            @else
                <x-ttcw.form.button color="info" wire:click="save">Opslaan</x-ttcw.form.button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
