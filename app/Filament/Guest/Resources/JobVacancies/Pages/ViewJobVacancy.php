<?php

namespace App\Filament\Guest\Resources\JobVacancies\Pages;

use App\Filament\Guest\Resources\JobVacancies\JobVacancyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions\Action;
// use Filament\Support\Enums\ActionSize;

class ViewJobVacancy extends ViewRecord
{
    protected static string $resource = JobVacancyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('apply')
                ->label('Apply Now')
                ->icon('heroicon-m-pencil-square')
                ->color('primary')
                // ->size(ActionSize::Large)
                ->url(fn() => route('filament.lobby.resources.job-applications.create', [
                    'job_vacancy_id' => $this->record->id,
                    // or 'workforce_id' => $this->record->workforce_id if you prefer
                ]))
        ];
    }
}
