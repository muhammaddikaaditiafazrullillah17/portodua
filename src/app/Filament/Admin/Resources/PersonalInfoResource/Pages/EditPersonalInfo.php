<?php

namespace App\Filament\Admin\Resources\PersonalInfoResource\Pages;

use App\Filament\Admin\Resources\PersonalInfoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalInfo extends EditRecord
{
    protected static string $resource = PersonalInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}