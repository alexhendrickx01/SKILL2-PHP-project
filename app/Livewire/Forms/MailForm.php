<?php

namespace App\Livewire\Forms;

use App\Models\Mail;
use Livewire\Attributes\Validate;
use Livewire\Form;

class MailForm extends Form
{
    // Youssouf Nait Salah - r1011105
    public $id = null;

    #[Validate('required', 'string')]
    public $name = null;

    #[Validate('required', 'string')]
    public $subject = '';

    #[Validate('required', 'string')]
    public $content = '';


    public function update(Mail $mail): void
    {
        $this->validate();
        $mail->update([
            'name' => $this->name,
            'subject' => $this->subject,
            'content' => $this->content
        ]);
    }

    public function create(): void
    {
        $this->validate();

        Mail::create([
            'name' => $this->name,
            'subject' => $this->subject,
            'content' => $this->content
        ]);
    }

}
