<?php

namespace App\Filament\Lobby\Resources\BidSubmissions\Pages;

use App\Filament\Lobby\Resources\BidSubmissions\BidSubmissionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBidSubmission extends ViewRecord
{
    protected static string $resource = BidSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
