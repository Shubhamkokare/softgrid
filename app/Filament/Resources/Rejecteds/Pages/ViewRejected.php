<?php

namespace App\Filament\Resources\Rejecteds\Pages;

use App\Filament\Resources\Rejecteds\RejectedResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRejected extends ViewRecord
{
    protected static string $resource = RejectedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
