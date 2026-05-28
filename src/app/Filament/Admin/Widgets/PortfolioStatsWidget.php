<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortfolioStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProjects = Project::query()->count();

        $finalProject = Project::query()
            ->where('is_final_project', true)
            ->latest()
            ->first();

        $totalMessages = ContactMessage::query()->count();

        $unreadMessages = ContactMessage::query()
            ->where('is_read', false)
            ->count();

        return [
            Stat::make('Total Project', $totalProjects)
                ->description('Semua project portfolio')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),

            Stat::make('Project Akhir', $finalProject?->title ?? 'Belum ada')
                ->description($finalProject ? 'Status: ' . $finalProject->status_label : 'Belum ditentukan')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('warning'),

            Stat::make('Progress Project Akhir', $finalProject ? $finalProject->progress_percent . '%' : '0%')
                ->description('Progress laporan/project akhir')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('success'),

            Stat::make('Contact Messages', $totalMessages)
                ->description($unreadMessages . ' pesan belum dibaca')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($unreadMessages > 0 ? 'danger' : 'success'),
        ];
    }
}