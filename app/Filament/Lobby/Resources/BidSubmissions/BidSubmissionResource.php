<?php

namespace App\Filament\Lobby\Resources\BidSubmissions;

use App\Filament\Lobby\Resources\BidSubmissions\Pages\CreateBidSubmission;
use App\Filament\Lobby\Resources\BidSubmissions\Pages\EditBidSubmission;
use App\Filament\Lobby\Resources\BidSubmissions\Pages\ListBidSubmissions;
use App\Filament\Lobby\Resources\BidSubmissions\Pages\ViewBidSubmission;
use App\Filament\Lobby\Resources\BidSubmissions\Schemas\BidSubmissionForm;
use App\Filament\Lobby\Resources\BidSubmissions\Schemas\BidSubmissionInfolist;
use App\Filament\Lobby\Resources\BidSubmissions\Tables\BidSubmissionsTable;
use App\Models\BidSubmission;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BidSubmissionResource extends Resource
{
    protected static ?string $model = BidSubmission::class;
    protected static ?int $navigationSort = 2;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCurrencyDollar;
    protected static string|UnitEnum|null $navigationGroup = 'Procurement';
    protected static ?string $navigationLabel = 'Proposals';
    protected static ?string $recordTitleAttribute = 'proposal_summary';

    public static function form(Schema $schema): Schema
    {
        return BidSubmissionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BidSubmissionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BidSubmissionsTable::configure($table);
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
            'index' => ListBidSubmissions::route('/'),
            'create' => CreateBidSubmission::route('/create'),
            'view' => ViewBidSubmission::route('/{record}'),
            'edit' => EditBidSubmission::route('/{record}/edit'),
        ];
    }
}
