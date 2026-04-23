<?php

namespace App\Filament\Resources\Aspirantes\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class AspiranteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nombre')
                    ->label('Nombre')
                    ->required(),

                TextInput::make('correo')
                    ->label('Correo')
                    ->email()
                    ->required(),

                TextInput::make('telefono')
                    ->label('Teléfono'),

                Select::make('universidad_id')
                    ->label('Universidad')
                    ->relationship('universidad', 'nombre')
              
                    ->required(),

                Select::make('carrera_id')
                    ->label('Carrera')
                    ->relationship('carrera', 'nombre')
                    
                    ->required(),

            ]);
    }
}