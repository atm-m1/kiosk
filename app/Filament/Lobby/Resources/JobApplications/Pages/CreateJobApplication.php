<?php

namespace App\Filament\Lobby\Resources\JobApplications\Pages;

use App\Filament\Lobby\Resources\JobApplications\JobApplicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJobApplication extends CreateRecord
{
    protected static string $resource = JobApplicationResource::class;


    public function mount(): void
    {
        parent::mount();

        $jobVacancyId = request()->get('job_vacancy_id');
        if ($jobVacancyId) {
            $this->form->fill([
                'job_vacancy_id' => $jobVacancyId,
                'user_id' => auth()->id(),
            ]);
        }
    }
}
