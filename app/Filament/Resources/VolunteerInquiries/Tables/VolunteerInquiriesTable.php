<?php

namespace App\Filament\Resources\VolunteerInquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VolunteerInquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('read_at')
                    ->label('Estado')
                    ->badge()
                    ->state(fn ($record): string => $record->read_at ? 'Leído' : 'Nuevo')
                    ->color(fn (string $state): string => $state === 'Leído' ? 'gray' : 'warning'),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('month')
                    ->label('Mes')
                    ->formatStateUsing(fn (?int $state): string => $state
                        ? (__('site.months')[$state] ?? (string) $state)
                        : '—')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Recibido')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make()->label('Ver'),
                DeleteAction::make()->label('Eliminar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Eliminar seleccionados'),
                ]),
            ])
            ->emptyStateHeading('Sin solicitudes aún')
            ->emptyStateDescription('Los formularios de voluntariado de Nosotros aparecerán aquí.');
    }
}
