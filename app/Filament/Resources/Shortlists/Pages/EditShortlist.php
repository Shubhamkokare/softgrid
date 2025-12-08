<?php

namespace App\Filament\Resources\Shortlists\Pages;

use App\Filament\Resources\Shortlists\ShortlistResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditShortlist extends EditRecord
{
    protected static string $resource = ShortlistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
