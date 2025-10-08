<?php

namespace App\Filament\Resources\Songs\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SongInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('genre_id')
                    ->numeric(),
                TextEntry::make('brand_id')
                    ->numeric(),
                ImageEntry::make('image_path'),
                TextEntry::make('song_path'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
