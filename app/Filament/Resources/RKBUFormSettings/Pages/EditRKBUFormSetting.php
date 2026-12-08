<?php

namespace App\Filament\Resources\RKBUFormSettings\Pages;

use App\Filament\Resources\RKBUFormSettings\RKBUFormSettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRKBUFormSetting extends EditRecord
{
    protected static string $resource = RKBUFormSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
