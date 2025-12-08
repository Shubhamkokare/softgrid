<?php

namespace App\Filament\Resources\Selecteds\Pages;

use App\Filament\Resources\Selecteds\SelectedResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSelected extends EditRecord
{
    protected static string $resource = SelectedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
