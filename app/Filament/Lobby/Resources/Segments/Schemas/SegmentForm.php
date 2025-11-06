<?php

namespace App\Filament\Lobby\Resources\Segments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SegmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('segmentable_type')
                    ->required(),
                TextInput::make('segmentable_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
