<?php

namespace App\Filament\Lobby\Resources\Companies;

use App\Filament\Lobby\Resources\Companies\Pages\CreateCompany;
use App\Filament\Lobby\Resources\Companies\Pages\EditCompany;
use App\Filament\Lobby\Resources\Companies\Pages\ListCompanies;
use App\Filament\Lobby\Resources\Companies\Pages\ViewCompany;
use App\Filament\Lobby\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Lobby\Resources\Companies\Schemas\CompanyInfolist;
use App\Filament\Lobby\Resources\Companies\Tables\CompaniesTable;
use App\Models\Company;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

        protected static ?int $navigationSort = 1;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;
    // protected static string|UnitEnum|null $navigationGroup = 'Organizations';
    protected static ?string $navigationLabel = 'Companies';
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CompanyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CompanyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompaniesTable::configure($table);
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
            'index' => ListCompanies::route('/'),
            'create' => CreateCompany::route('/create'),
            'view' => ViewCompany::route('/{record}'),
            'edit' => EditCompany::route('/{record}/edit'),
        ];
    }
}
