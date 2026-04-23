<?php

namespace App\Filament\Resources\Carreras\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class CarreraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nombre')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),

                TextInput::make('imagen')
                    ->label('Imagen (URL)')
                    ->maxLength(255),

                Textarea::make('descripcion')
                ->columnSpanFull()
                    ->label('Descripción')
                    ->rows(4),

                Textarea::make('perfil_ingreso')
                    ->label('Perfil de ingreso')
                    ->rows(4),

                Textarea::make('perfil_egreso')
                    ->label('Perfil de egreso')
                    ->rows(4),

                TextInput::make('contacto')
                    ->label('Contacto')
                    ->maxLength(255),

            ]);
    }
}