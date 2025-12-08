<?php

namespace App\Filament\Resources\Rejecteds;

use App\Filament\Resources\Rejecteds\Pages\CreateRejected;
use App\Filament\Resources\Rejecteds\Pages\EditRejected;
use App\Filament\Resources\Rejecteds\Pages\ListRejecteds;
use App\Filament\Resources\Rejecteds\Pages\ViewRejected;
use App\Filament\Resources\Rejecteds\Schemas\RejectedForm;
use App\Filament\Resources\Rejecteds\Schemas\RejectedInfolist;
use App\Filament\Resources\Rejecteds\Tables\RejectedsTable;
use App\Models\Rejected;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RejectedResource extends Resource
{
    protected static ?string $model = Rejected::class;

protected static BackedEnum | string | null $navigationIcon = 'heroicon-o-document-check';
    protected static string | \UnitEnum | null $navigationGroup = 'Career Management';
    
    protected static ?string $recordTitleAttribute = 'Rejected';

    public static function form(Schema $schema): Schema
    {
        return RejectedForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RejectedInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RejectedsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRejecteds::route('/'),
            'create' => CreateRejected::route('/create'),
            'view' => ViewRejected::route('/{record}'),
            'edit' => EditRejected::route('/{record}/edit'),
        ];
    }
}
