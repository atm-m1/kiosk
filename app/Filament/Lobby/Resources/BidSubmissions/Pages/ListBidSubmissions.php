<?php

namespace App\Filament\Lobby\Resources\BidSubmissions\Pages;

use App\Filament\Lobby\Resources\BidSubmissions\BidSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBidSubmissions extends ListRecords
{
    protected static string $resource = BidSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
