<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        ContactMessage::updateOrCreate(
            [
                'email' => 'dosen@example.com',
                'subject' => 'Review Website Portfolio',
            ],
            [
                'name' => 'Dosen Penguji',
                'message' => 'Website portfolio sudah dibuat dengan Laravel, Livewire, Blade, Filament v3, MariaDB, dan Docker. Mohon dilakukan review terhadap fitur Home, Project, Contact, dan Admin Panel.',
                'is_read' => false,
                'read_at' => null,
            ]
        );

        ContactMessage::updateOrCreate(
            [
                'email' => 'recruiter@example.com',
                'subject' => 'Kerja Sama Project',
            ],
            [
                'name' => 'Recruiter',
                'message' => 'Saya tertarik dengan project Laravel dan Filament yang ditampilkan pada website portfolio ini.',
                'is_read' => true,
                'read_at' => now(),
            ]
        );
    }
}