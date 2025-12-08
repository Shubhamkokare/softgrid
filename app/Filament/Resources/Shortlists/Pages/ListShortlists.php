<?php

namespace App\Filament\Resources\Shortlists\Pages;

use App\Filament\Resources\Shortlists\ShortlistResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListShortlists extends ListRecords
{
    protected static string $resource = ShortlistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
