<?php

namespace App\Filament\Resources\RKBUFormSettings\Pages;

use App\Filament\Resources\RKBUFormSettings\RKBUFormSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRKBUFormSettings extends ListRecords
{
    protected static string $resource = RKBUFormSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
