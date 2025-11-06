<?php

namespace App\Filament\Lobby\Resources\Users\Pages;

use App\Filament\Lobby\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
