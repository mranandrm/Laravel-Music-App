<?php

namespace App\Filament\Resources\Songs\Pages;

use App\Filament\Resources\Songs\SongResource;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Pages\ViewRecord;

class ViewSong extends ViewRecord
{
    protected static string $resource = SongResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
protected function getFormSchema(): array
    {
        return [
            Placeholder::make('Name')
                ->content(fn ($record) => $record->name),

            Placeholder::make('Image')
                ->content(fn ($record) => '<img src="' . url($record->GetImagePath()) . '" style="max-width:200px; height:auto;">'),

            Placeholder::make('Song')
                ->content(fn ($record) => '<audio controls src="' . url($record->GetSongPath()) . '"></audio>'),
        ];
    }
}
