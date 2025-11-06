<?php

namespace App\Filament\Lobby\Resources\JobVacancies;

use App\Filament\Lobby\Resources\JobVacancies\Pages\CreateJobVacancy;
use App\Filament\Lobby\Resources\JobVacancies\Pages\EditJobVacancy;
use App\Filament\Lobby\Resources\JobVacancies\Pages\ListJobVacancies;
use App\Filament\Lobby\Resources\JobVacancies\Schemas\JobVacancyForm;
use App\Filament\Lobby\Resources\JobVacancies\Tables\JobVacanciesTable;
use App\Models\JobVacancy;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JobVacancyResource extends Resource
{
    protected static ?string $model = JobVacancy::class;
    protected static ?int $navigationSort = 1;
    protected static string|BackedEnum|null $navigationIcon = 'myicon-c-chair';
    protected static string|UnitEnum|null $navigationGroup = 'Career';
    protected static ?string $navigationLabel = 'Vacancies';
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return JobVacancyForm::configure($schema);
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
            'create' => CreateJobVacancy::route('/create'),
            'edit' => EditJobVacancy::route('/{record}/edit'),
        ];
    }
}
