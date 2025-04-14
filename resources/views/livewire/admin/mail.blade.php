<div class="flex items-start">
    <div class="w-full p-4">
        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold">Mails</h1>
            <x-ttcw.form.button color="success" wire:click="newMail">Nieuwe Mail</x-ttcw.form.button>
        </div>

        <x-ttcw.section>
            <div class="h-96 overflow-y-auto">
                <table class="w-full text-center">
                    <thead>
                    <tr class="bg-gray-200">
                        <th>Naam</th>
                        <th>Onderwerp</th>
                        <th>Inhoud Bewerken</th>
                        <th>Verwijderen</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($mails as $mail)
                        <tr class="border-t">
                            <td>{{ $mail->name }}</td>
                            <td>{{ $mail->subject }}</td>
                            <td>
                                <x-phosphor-pencil-line-duotone class="w-5 text-gray-500 hover:text-black cursor-pointer" wire:click="edit({{ $mail->id }})" />
                            </td>
                            <td>
                                <x-phosphor-trash-duotone class="w-5 text-gray-500 hover:text-error cursor-pointer" onclick="confirmDeletion({{ $mail->id }})" />
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $mails->links() }}
            </div>
        </x-ttcw.section>
    </div>

    <x-dialog-modal id="mailModal" wire:model="showModal">
        <x-slot name="title">
            <h2>{{ $form && $form->id ? 'Mail Bewerken' : 'Nieuwe Mail' }}</h2>
        </x-slot>

        <x-slot name="content">
            <div class="mt-4">
                <x-label for="name" value="Naam" />
                <x-input wire:model="form.name" id="name" class="block mt-1 w-full" />
            </div>

            <div class="mt-4">
                <x-label for="subject" value="Onderwerp" />
                <x-input wire:model="form.subject" id="subject" class="block mt-1 w-full" />
            </div>

            <div class="mt-4">
                <x-label for="content" value="Inhoud" />
                <x-ttcw.form.textarea wire:model="form.content" id="content" class="block mt-1 w-full h-96"></x-ttcw.form.textarea>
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
