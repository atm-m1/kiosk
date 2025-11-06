<?php

namespace App\Filament\Lobby\Resources\JobApplications\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('job_vacancy_id')
                    ->relationship(name: 'vacancy', titleAttribute: 'title'),
                Select::make('user_id')
                    ->relationship(name: 'user', titleAttribute: 'name'),
                Textarea::make('cover_letter')
                    ->columnSpanFull(),
                TextInput::make('resume_path'),
                Textarea::make('additional_data')
                    ->columnSpanFull(),
            ]);
    }
}
