<?php

namespace App\Filament\Resources\RKBUFormSettings\Tables;

use App\Models\RKBUFormSetting;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class RKBUFormSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahunAnggaran.name')
                    ->label('Tahun Anggaran')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('link')
                    ->label('Link Form')
                    ->state(fn (RKBUFormSetting $record) => url('/rkbu/' . $record->slug))
                    ->copyable()
                    ->copyMessage('Link disalin')
                    ->icon('heroicon-o-link')
                    ->limit(40)
                    ->tooltip(fn (RKBUFormSetting $record) => url('/rkbu/' . $record->slug)),

                ToggleColumn::make('is_public')
                    ->label('Publik'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(function (RKBUFormSetting $record): string {
                        if (! $record->is_public) {
                            return 'Private';
                        }
                        if ($record->opens_at?->isFuture()) {
                            return 'Belum dibuka';
                        }
                        if ($record->closes_at?->isPast()) {
                            return 'Ditutup';
                        }

                        return 'Terbuka';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Terbuka'      => 'success',
                        'Belum dibuka' => 'warning',
                        'Ditutup'      => 'danger',
                        default        => 'gray',
                    }),

                TextColumn::make('opens_at')
                    ->label('Dibuka')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('Langsung')
                    ->sortable(),

                TextColumn::make('closes_at')
                    ->label('Ditutup')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('Tanpa batas')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_public')
                    ->label('Akses')
                    ->trueLabel('Publik')
                    ->falseLabel('Private'),
            ])
            ->recordActions([
                Action::make('buka')
                    ->label('Buka')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (RKBUFormSetting $record) => url('/rkbu/' . $record->slug))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}