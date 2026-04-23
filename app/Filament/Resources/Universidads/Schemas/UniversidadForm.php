<?php

namespace App\Filament\Resources\Universidads\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;


class UniversidadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                Fileupload::make('imagen'),
                Textarea::make('descripcion')
                    ->columnSpanFull(),
                TextInput::make('web'),
                TextInput::make('telefono')
                    ->tel(),
                TextInput::make('contacto'),
                TextInput::make('youtube'),
                TextInput::make('facebook'),
                TextInput::make('instagram'),
            ]);
    }
}
