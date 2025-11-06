<?php

namespace App\Filament\Lobby\Resources\BidSubmissions\Pages;

use App\Filament\Lobby\Resources\BidSubmissions\BidSubmissionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBidSubmission extends EditRecord
{
    protected static string $resource = BidSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
