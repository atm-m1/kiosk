<?php

namespace App\Filament\Guest\Resources\Products\Pages;

use App\Filament\Guest\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;
}
