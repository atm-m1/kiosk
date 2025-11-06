<?php

namespace App\Filament\Lobby\Resources\JobApplications;

use App\Filament\Lobby\Resources\JobApplications\Pages\CreateJobApplication;
use App\Filament\Lobby\Resources\JobApplications\Pages\EditJobApplication;
use App\Filament\Lobby\Resources\JobApplications\Pages\ListJobApplications;
use App\Filament\Lobby\Resources\JobApplications\Pages\ViewJobApplication;
use App\Filament\Lobby\Resources\JobApplications\Schemas\JobApplicationForm;
use App\Filament\Lobby\Resources\JobApplications\Schemas\JobApplicationInfolist;
use App\Filament\Lobby\Resources\JobApplications\Tables\JobApplicationsTable;
use App\Models\JobApplication;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JobApplicationResource extends Resource
{
    protected static ?string $model = JobApplication::class;
    protected static ?int $navigationSort = 2;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    protected static string|UnitEnum|null $navigationGroup = 'Career';
    protected static ?string $navigationLabel = 'Applications';

    protected static ?string $recordTitleAttribute = 'cover_letter';

    public static function form(Schema $schema): Schema
    {
        return JobApplicationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return JobApplicationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobApplicationsTable::configure($table);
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
            'index' => ListJobApplications::route('/'),
            'create' => CreateJobApplication::route('/create'),
            'view' => ViewJobApplication::route('/{record}'),
            'edit' => EditJobApplication::route('/{record}/edit'),
        ];
    }
}
