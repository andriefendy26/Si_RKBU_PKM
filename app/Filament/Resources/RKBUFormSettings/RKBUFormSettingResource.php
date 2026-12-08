<?php

namespace App\Filament\Resources\RKBUFormSettings;

use App\Filament\Resources\RKBUFormSettings\Pages\CreateRKBUFormSetting;
use App\Filament\Resources\RKBUFormSettings\Pages\EditRKBUFormSetting;
use App\Filament\Resources\RKBUFormSettings\Pages\ListRKBUFormSettings;
use App\Filament\Resources\RKBUFormSettings\Schemas\RKBUFormSettingForm;
use App\Filament\Resources\RKBUFormSettings\Tables\RKBUFormSettingsTable;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Models\RKBUFormSetting;

class RKBUFormSettingResource extends Resource
{
    protected static ?string $model = RKBUFormSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $recordTitleAttribute = 'slug';

    public static function form(Schema $schema): Schema
    {
        return RKBUFormSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RKBUFormSettingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRKBUFormSettings::route('/'),
            'create' => CreateRKBUFormSetting::route('/create'),
            'edit' => EditRKBUFormSetting::route('/{record}/edit'),
        ];
    }
}
