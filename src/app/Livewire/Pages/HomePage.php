<?php

namespace App\Livewire\Pages;

use App\Models\PersonalInfo;
use App\Models\Project;
use App\Models\Skill;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class HomePage extends Component
{
    public function render()
    {
        return view('livewire.pages.home-page', [
            'profile' => PersonalInfo::query()->latest()->first(),

            'skills' => Skill::query()
                ->where('is_active', true)
                ->orderBy('category')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->groupBy('category'),

            'featuredProjects' => Project::query()
                ->where('is_featured', true)
                ->latest()
                ->take(3)
                ->get(),

            'finalProject' => Project::query()
                ->where('is_final_project', true)
                ->latest()
                ->first(),
        ]);
    }
}