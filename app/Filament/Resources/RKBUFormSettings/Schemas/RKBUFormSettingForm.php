<?php

namespace App\Filament\Resources\RKBUFormSettings\Schemas;

use Filament\Schemas\Schema;


use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class RKBUFormSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Select::make('id_tahun_anggaran')
                    ->label('Tahun Anggaran')
                    ->relationship(name: 'tahunAnggaran', titleAttribute: 'name')
                                    ->searchable()
                                    ->preload(),
                    // ->disabled($publik)
                    // ->dehydrated(),
                Toggle::make('is_public')->label('Form dapat diakses publik'),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                DateTimePicker::make('opens_at')->label('Dibuka'),
                DateTimePicker::make('closes_at')->label('Ditutup'),
            ]);
    }
}
