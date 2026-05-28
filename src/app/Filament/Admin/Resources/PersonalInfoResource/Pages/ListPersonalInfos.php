<?php

namespace App\Filament\Admin\Resources\PersonalInfoResource\Pages;

use App\Filament\Admin\Resources\PersonalInfoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalInfos extends ListRecords
{
    protected static string $resource = PersonalInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}