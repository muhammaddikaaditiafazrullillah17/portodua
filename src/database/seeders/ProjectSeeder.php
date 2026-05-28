<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::updateOrCreate(
            [
                'slug' => 'website-portofolio-laravel-livewire',
            ],
            [
                'title' => 'Website Portofolio Laravel Livewire',
                'short_description' => 'Website portofolio personal responsif dengan halaman Home, Project, Contact, dan admin panel Filament v3.',
                'description' => '<p>Website Portofolio Laravel Livewire adalah aplikasi web personal yang dibuat untuk memenuhi kebutuhan UTS Pemrograman Web. Website ini menampilkan profil profesional, daftar skill, showcase project, dan form contact dinamis yang tersimpan ke database.</p><p>Aplikasi ini menggunakan Laravel sebagai framework utama, Livewire dan Blade untuk frontend, Filament v3 untuk admin panel, MariaDB sebagai database, serta Docker sebagai environment development.</p>',

                'problem_analysis' => null,
                'system_requirements' => null,
                'architecture_explanation' => null,
                'diagram_description' => null,
                'diagram_url' => null,
                'report_file_url' => null,

                'tech_stack' => [
                    'Laravel',
                    'Livewire',
                    'Blade',
                    'Filament v3',
                    'MariaDB',
                    'Docker',
                ],
                'repository_url' => 'https://github.com/username/website-portofolio',
                'demo_url' => null,
                'thumbnail_url' => null,
                'status' => 'completed',
                'progress_percent' => 100,
                'is_featured' => true,
                'is_final_project' => false,
                'started_at' => now()->subDays(7)->toDateString(),
                'completed_at' => now()->toDateString(),
            ]
        );

        Project::updateOrCreate(
            [
                'slug' => 'simanis-sistem-manajemen-siswa',
            ],
            [
                'title' => 'SIMANIS - Sistem Manajemen Siswa',
                'short_description' => 'Aplikasi sistem manajemen siswa berbasis Laravel, Filament v3, Livewire, Blade, dan MariaDB.',
                'description' => '<p>SIMANIS adalah sistem manajemen siswa yang dirancang untuk membantu proses pengelolaan data siswa, guru, kelas, jadwal, dan informasi akademik dalam satu aplikasi terpusat.</p><p>Project ini menggunakan pendekatan MVC dengan Laravel. Admin panel dibuat menggunakan Filament v3 agar data dapat dikelola secara dinamis melalui backend.</p>',

                'problem_analysis' => '<p>Pengelolaan data siswa, guru, kelas, dan informasi akademik sering dilakukan secara terpisah. Hal ini dapat menyebabkan data sulit dipantau, proses pencarian lambat, serta risiko data tidak konsisten.</p><p>Dibutuhkan sistem terpusat yang dapat membantu admin sekolah dalam mengelola data akademik secara lebih rapi, cepat, dan terstruktur.</p>',

                'system_requirements' => '<ul><li>Admin dapat mengelola data siswa.</li><li>Admin dapat mengelola data guru.</li><li>Admin dapat mengelola data kelas.</li><li>Admin dapat memantau status progress pengembangan sistem.</li><li>Sistem memiliki panel backend untuk CRUD data.</li><li>Sistem menggunakan database MariaDB untuk menyimpan data.</li></ul>',

                'architecture_explanation' => '<p>Sistem menggunakan arsitektur MVC dari Laravel. Model digunakan untuk komunikasi dengan database, View menggunakan Blade dan Livewire untuk tampilan frontend, sedangkan Controller/Livewire Component menangani alur data aplikasi.</p><p>Admin panel menggunakan Filament v3 untuk mempercepat pembuatan fitur CRUD. Database yang digunakan adalah MariaDB dan environment development menggunakan Docker.</p>',

                'diagram_description' => '<p>Alur sistem dimulai dari admin login ke dashboard, kemudian admin dapat mengelola data master seperti siswa, guru, kelas, dan project. Data yang dikelola akan tersimpan ke database dan ditampilkan kembali pada halaman frontend atau panel admin sesuai kebutuhan.</p>',

                'diagram_url' => null,
                'report_file_url' => null,

                'tech_stack' => [
                    'Laravel',
                    'Filament v3',
                    'Livewire',
                    'Blade',
                    'MariaDB',
                    'Docker',
                ],
                'repository_url' => 'https://github.com/username/simanis',
                'demo_url' => null,
                'thumbnail_url' => null,
                'status' => 'in_progress',
                'progress_percent' => 65,
                'is_featured' => true,
                'is_final_project' => true,
                'started_at' => now()->subDays(14)->toDateString(),
                'completed_at' => null,
            ]
        );

        Project::updateOrCreate(
            [
                'slug' => 'contact-management-filament',
            ],
            [
                'title' => 'Contact Management Filament',
                'short_description' => 'Fitur pengelolaan pesan contact dari frontend ke database dan backend Filament.',
                'description' => '<p>Contact Management Filament adalah fitur yang memungkinkan pengunjung website mengirim pesan melalui halaman contact. Pesan tersebut akan tersimpan ke database dan bisa dikelola melalui admin panel Filament.</p>',

                'problem_analysis' => null,
                'system_requirements' => null,
                'architecture_explanation' => null,
                'diagram_description' => null,
                'diagram_url' => null,
                'report_file_url' => null,

                'tech_stack' => [
                    'Laravel',
                    'Livewire',
                    'Blade',
                    'Filament v3',
                    'MariaDB',
                ],
                'repository_url' => 'https://github.com/username/contact-management-filament',
                'demo_url' => null,
                'thumbnail_url' => null,
                'status' => 'completed',
                'progress_percent' => 100,
                'is_featured' => false,
                'is_final_project' => false,
                'started_at' => now()->subDays(5)->toDateString(),
                'completed_at' => now()->subDays(1)->toDateString(),
            ]
        );
    }
}