<?php

namespace App\Filament\Lobby\Resources\BidSubmissions\Pages;

use App\Filament\Lobby\Resources\BidSubmissions\BidSubmissionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBidSubmission extends CreateRecord
{
    protected static string $resource = BidSubmissionResource::class;
    
    public function mount(): void
    {
        parent::mount();

        $bidId = request()->get('bid_id');
        if ($bidId) {
            $this->form->fill([
                'bid_id' => $bidId,
                'user_id' => auth()->id(),
            ]);
        }
    }
}
