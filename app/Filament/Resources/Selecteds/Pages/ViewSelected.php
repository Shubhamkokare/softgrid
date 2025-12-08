<?php

namespace App\Filament\Resources\Selecteds\Pages;

use App\Filament\Resources\Selecteds\SelectedResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSelected extends ViewRecord
{
    protected static string $resource = SelectedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
