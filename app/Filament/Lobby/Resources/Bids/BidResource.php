<?php

namespace App\Filament\Lobby\Resources\Bids;

use App\Filament\Lobby\Resources\Bids\Pages\CreateBid;
use App\Filament\Lobby\Resources\Bids\Pages\EditBid;
use App\Filament\Lobby\Resources\Bids\Pages\ListBids;
use App\Filament\Lobby\Resources\Bids\Schemas\BidForm;
use App\Filament\Lobby\Resources\Bids\Tables\BidsTable;
use App\Models\Bid;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BidResource extends Resource
{
    protected static ?string $model = Bid::class;
    protected static ?int $navigationSort = 1;
    protected static string|BackedEnum|null $navigationIcon = 'myicon-bid';
    protected static string|UnitEnum|null $navigationGroup = 'Procurement';
    protected static ?string $navigationLabel = 'Bids';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return BidForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BidsTable::configure($table);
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
            'index' => ListBids::route('/'),
            'create' => CreateBid::route('/create'),
            'edit' => EditBid::route('/{record}/edit'),
        ];
    }
}
