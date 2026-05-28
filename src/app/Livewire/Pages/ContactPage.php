<?php

namespace App\Livewire\Pages;

use App\Models\ContactMessage;
use App\Models\PersonalInfo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ContactPage extends Component
{
    public string $name = '';

    public string $email = '';

    public string $subject = '';

    public string $message = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => 'nama',
            'email' => 'email',
            'subject' => 'subjek',
            'message' => 'pesan',
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        ContactMessage::create($validated);

        $this->reset([
            'name',
            'email',
            'subject',
            'message',
        ]);

        session()->flash('success', 'Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.');
    }

    public function render()
    {
        return view('livewire.pages.contact-page', [
            'profile' => PersonalInfo::query()->latest()->first(),
        ]);
    }
}