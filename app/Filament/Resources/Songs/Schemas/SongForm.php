<?php

namespace App\Filament\Resources\Songs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SongForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('genre_id')
                    ->required()
                    ->numeric(),
                TextInput::make('brand_id')
                    ->required()
                    ->numeric(),
               FileUpload::make('image_path')
                    ->label('Song Image')
                    ->disk('public')                  // store in public disk
                    ->directory('images')            // storage/app/public/images
                    ->image()
                    ->required(),

                FileUpload::make('song_path')
                    ->label('Audio File')
                    ->disk('public')                  // store in public disk
                    ->directory('songs/audio')       // storage/app/public/songs/audio
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/wav'])
                    ->required(),
            ]);
    }   
}
