<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\MailForm;
use App\Models\Mail as MailModel;
use App\Traits\SweetAlertTrait;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Youssouf Nait Salah - R1011105','title' => 'Mails beheren'])]
class Mail extends Component
{
    use WithPagination;
    use SweetAlertTrait;

    public $showModal = false;
    public MailForm $form;

    protected $fillable = ['name', 'subject', 'content'];

    public function newMail(): void
    {
        $this->form->reset();
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function createMail(): void
    {
        $this->form->create();
        $this->showModal = false;
        $this->swalToast("De mail is aangemaakt",
            'info', [
                'icon' => 'success'
            ]);
    }

    public function edit($id): void
    {
        $this->resetErrorBag();
        $mail = MailModel::findOrFail($id);
        $this->form->fill($mail);
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->form->validate();

        $mail = MailModel::findOrFail($this->form->id);
        $this->form->update($mail);

        $this->showModal = false;

        $this->swalToast("De mail <b><i>{$this->form->name}</i></b> is aangepast",
            'info', ['icon' => 'success']
        );
    }


    public function delete($id)
    {
        $mail = MailModel::findOrFail($id);
        $mail->delete();
        $this->swalToast("De mail <b><i>{$mail->name}</i></b> is verwijderd",
            'info', [
                'icon' => 'info'
            ]);
    }

    public function render()
    {
        $mails = MailModel::paginate(10);
        return view('livewire.admin.mail', [
            'mails' => $mails
        ]);
    }
}


