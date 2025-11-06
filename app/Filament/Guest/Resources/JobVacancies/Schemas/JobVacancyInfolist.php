<?php

namespace App\Filament\Guest\Resources\JobVacancies\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class JobVacancyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('workforce_id'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('responsibilities')
                    ->columnSpanFull(),
                TextEntry::make('qualifications')
                    ->columnSpanFull(),
                TextEntry::make('closing_date')
                    ->date()
                    ->since()
                    ->placeholder('-'),
            ]);
    }
}
