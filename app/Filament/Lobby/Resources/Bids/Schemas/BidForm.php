<?php

namespace App\Filament\Lobby\Resources\Bids\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BidForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reference_number')
                    ->required(),
                Textarea::make('details')
                    ->columnSpanFull(),
                DatePicker::make('submission_deadline'),
                Toggle::make('is_open')
                    ->required(),
            ]);
    }
}
