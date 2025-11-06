<?php

namespace App\Filament\Lobby\Resources\Bids\Pages;

use App\Filament\Lobby\Resources\Bids\BidResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBids extends ListRecords
{
    protected static string $resource = BidResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
