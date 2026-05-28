<?php

namespace Database\Seeders;

use App\Models\PersonalInfo;
use Illuminate\Database\Seeder;

class PersonalInfoSeeder extends Seeder
{
    public function run(): void
    {
        PersonalInfo::updateOrCreate(
            [
                'email' => 'admin@admin.com',
            ],
            [
                'name' => 'Nama Kamu',
                'title' => 'Laravel Developer | Filament v3 | Livewire',
                'bio' => 'Saya adalah mahasiswa Teknik Informatika yang fokus membangun aplikasi web menggunakan Laravel, Livewire, Blade, Filament v3, MariaDB, dan Docker. Website portfolio ini dibuat sebagai project UTS Pemrograman Web dengan konsep MVC dan admin panel dinamis.',
                'phone' => '081234567890',
                'location' => 'Jakarta, Indonesia',
                'github_url' => 'https://github.com/username',
                'linkedin_url' => 'https://linkedin.com/in/username',
                'photo_url' => null,
            ]
        );
    }
}