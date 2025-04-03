<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\MailForm;
use App\Models\Mail as MailModel;
use App\Traits\SweetAlertTrait;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Mail extends Component
{
    use WithPagination;
    use SweetAlertTrait;

    public $showModal = false;
    public MailForm $form;

    public function create()
    {
        $this->reset('form');
        $this->showModal = true;
    }

    public function edit($id): void
    {
        $this->resetErrorBag();
        $mail = MailModel::findOrFail($id);
        $this->form->fill($mail);
        $this->showModal = true;
    }

    public function createMail(): void
    {
        $this->form->create();
        $this->showModal = false;
        $this->swalToast("The Mail<b><i>{$this->form->name} </i></b> has been created",
            'info', [
                'icon' => 'success'
            ]);
    }

    public function save(): void
    {
        $this->form->validate(); // Validate the form before saving

        MailModel::updateOrCreate(
            ['id' => $this->form->id],
            [
                'name' => $this->form->name,
                'subject' => $this->form->subject,
                'content' => $this->form->content
            ]
        );

        $this->showModal = false;
        $this->swalToast("The mail <b><i>{$this->form->name}</i></b> has been updated",
            'info', [
                'icon' => 'success'
            ]);
    }

    public function delete($id)
    {
        $mail = MailModel::findOrFail($id);
        $mail->delete();
        $this->swalToast("The mail <b><i>{$mail->name}</i></b> has been deleted",
            'info', [
                'icon' => 'info'
            ]);
    }

    #[Layout("layouts.ttc-westel-layout")]
    public function render()
    {
        $mails = MailModel::paginate(10);
        return view('livewire.admin.mail', [
            'mails' => $mails
        ]);
    }
}


