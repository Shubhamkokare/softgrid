<?php

namespace App\Filament\Resources\Rejecteds\Pages;

use App\Filament\Resources\Rejecteds\RejectedResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRejecteds extends ListRecords
{
    protected static string $resource = RejectedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
