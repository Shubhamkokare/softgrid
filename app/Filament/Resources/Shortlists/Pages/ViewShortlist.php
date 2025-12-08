<?php

namespace App\Filament\Resources\Shortlists\Pages;

use App\Filament\Resources\Shortlists\ShortlistResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewShortlist extends ViewRecord
{
    protected static string $resource = ShortlistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
