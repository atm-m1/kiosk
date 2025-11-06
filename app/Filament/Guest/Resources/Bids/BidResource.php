<?php

namespace App\Filament\Guest\Resources\Bids;

use App\Filament\Guest\Resources\Bids\Pages\ListBids;
use App\Filament\Guest\Resources\Bids\Pages\ViewBid;
use App\Filament\Guest\Resources\Bids\Schemas\BidForm;
use App\Filament\Guest\Resources\Bids\Schemas\BidInfolist;
use App\Filament\Guest\Resources\Bids\Tables\BidsTable;
use App\Models\Bid;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BidResource extends Resource
{
    protected static ?string $model = Bid::class;
    protected static ?int $navigationSort = 2;
    protected static string|BackedEnum|null $navigationIcon = 'myicon-bid';
    protected static ?string $navigationLabel = 'Open Bids';

    protected static ?string $recordTitleAttribute = 'details';

    public static function form(Schema $schema): Schema
    {
        return BidForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BidInfolist::configure($schema);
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
            'view' => ViewBid::route('/{record}'),
        ];
    }
}
