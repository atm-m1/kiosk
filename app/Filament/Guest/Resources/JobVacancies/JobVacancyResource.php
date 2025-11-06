<?php

namespace App\Filament\Guest\Resources\JobVacancies;

use App\Filament\Guest\Resources\JobVacancies\Pages\ListJobVacancies;
use App\Filament\Guest\Resources\JobVacancies\Pages\ViewJobVacancy;
use App\Filament\Guest\Resources\JobVacancies\Schemas\JobVacancyForm;
use App\Filament\Guest\Resources\JobVacancies\Schemas\JobVacancyInfolist;
use App\Filament\Guest\Resources\JobVacancies\Tables\JobVacanciesTable;
use App\Models\JobVacancy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JobVacancyResource extends Resource
{
    protected static ?string $model = JobVacancy::class;

    protected static ?int $navigationSort = 3;
    protected static string|BackedEnum|null $navigationIcon = 'myicon-careers';
    protected static ?string $navigationLabel = 'Careers';
    protected static ?string $recordTitleAttribute = 'title';


    public static function form(Schema $schema): Schema
    {
        return JobVacancyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return JobVacancyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobVacanciesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobVacancies::route('/'),
            'view' => ViewJobVacancy::route('/{record}'),
        ];
    }
}
