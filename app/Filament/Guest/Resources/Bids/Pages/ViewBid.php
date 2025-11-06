<?php

namespace App\Filament\Guest\Resources\Bids\Pages;

use App\Filament\Guest\Resources\Bids\BidResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions\Action;

class ViewBid extends ViewRecord
{
    protected static string $resource = BidResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('apply')
                ->label('Propose')
                ->icon('heroicon-m-pencil-square')
                ->color('primary')
                // ->size(ActionSize::Large)
                ->url(fn() => route('filament.lobby.resources.bid-submissions.create', [
                    'bid_id' => $this->record->id,
                    // or 'workforce_id' => $this->record->workforce_id if you prefer
                ]))
        ];
    }
}
