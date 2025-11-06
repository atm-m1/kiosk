<?php

namespace App\Filament\Lobby\Resources\BidSubmissions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class BidSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('bid_id')
                    ->relationship(name: 'Bid', titleAttribute: 'reference_number'),
                Select::make('user_id')
                    ->relationship(name: 'user', titleAttribute: 'name'),
                TextInput::make('company_name')
                    ->required(),
                TextInput::make('contact_person'),
                TextInput::make('contact_email')
                    ->email(),
                TextInput::make('contact_phone')
                    ->tel(),
                Textarea::make('proposal_summary')
                    ->columnSpanFull(),
                TextInput::make('proposal_file_path'),
                Textarea::make('additional_data')
                    ->columnSpanFull(),
            ]);
    }
}
