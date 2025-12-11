<?php

namespace App\Filament\Resources\Libros\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LibroInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('titulo'),
                TextEntry::make('autor'),
                TextEntry::make('editorial'),
                TextEntry::make('portada'),
                TextEntry::make('fecha_publicacion'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
