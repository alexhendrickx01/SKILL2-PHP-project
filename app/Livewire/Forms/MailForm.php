<?php

namespace App\Livewire\Forms;

use App\Models\Mail;
use Livewire\Attributes\Validate;
use Livewire\Form;

class MailForm extends Form
{
    public $id = null;

    #[Validate('required', 'string')]
    public $name = '';

    #[Validate('required', 'string')]
    public $subject = '';

    #[Validate('required', 'string')]
    public $content = '';

    protected $fillable = ['name', 'subject', 'content'];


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
