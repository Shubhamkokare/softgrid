<?php

namespace App\Filament\Resources\Selecteds\Pages;

use App\Filament\Resources\Selecteds\SelectedResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSelecteds extends ListRecords
{
    protected static string $resource = SelectedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
