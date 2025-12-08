<?php

namespace App\Filament\Resources\Rejecteds\Pages;

use App\Filament\Resources\Rejecteds\RejectedResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRejected extends EditRecord
{
    protected static string $resource = RejectedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
