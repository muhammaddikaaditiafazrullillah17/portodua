<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            [
                'name' => 'Laravel',
                'category' => 'Backend',
                'level' => 85,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Filament v3',
                'category' => 'Admin Panel',
                'level' => 82,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Livewire',
                'category' => 'Frontend',
                'level' => 78,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Blade',
                'category' => 'Frontend',
                'level' => 80,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'MariaDB',
                'category' => 'Database',
                'level' => 75,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Docker',
                'category' => 'Development Tools',
                'level' => 70,
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'MVC Architecture',
                'category' => 'Architecture',
                'level' => 83,
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                [
                    'name' => $skill['name'],
                ],
                $skill
            );
        }
    }
}