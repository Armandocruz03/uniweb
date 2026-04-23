<?php

namespace App\Filament\Resources\Carreras\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\ImageColumn;

class CarrerasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                    ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->disk('public') 
                    ->height(50)
                    ->width(50)
                    ->circular(),

                TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->descripcion),

                TextColumn::make('perfil_ingreso')
                    ->label('Perfil de ingreso')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->perfil_ingreso),

                TextColumn::make('perfil_egreso')
                    ->label('Perfil de egreso')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->perfil_egreso),


                TextColumn::make('contacto')
                    ->label('Contacto'),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
                    ->sortable(),

            ])

            ->recordActions([
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}



