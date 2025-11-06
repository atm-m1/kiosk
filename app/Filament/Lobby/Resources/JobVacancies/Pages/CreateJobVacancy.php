<?php

namespace App\Filament\Lobby\Resources\JobVacancies\Pages;

use App\Filament\Lobby\Resources\JobVacancies\JobVacancyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJobVacancy extends CreateRecord
{
    protected static string $resource = JobVacancyResource::class;
}
