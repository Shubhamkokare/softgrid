<?php

namespace App\Filament\Resources\Selecteds\Pages;

use App\Filament\Resources\Selecteds\SelectedResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSelected extends CreateRecord
{
    protected static string $resource = SelectedResource::class;
}
