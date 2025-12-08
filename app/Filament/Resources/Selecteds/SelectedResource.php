<?php

namespace App\Filament\Resources\Selecteds;

use App\Filament\Resources\Selecteds\Pages\CreateSelected;
use App\Filament\Resources\Selecteds\Pages\EditSelected;
use App\Filament\Resources\Selecteds\Pages\ListSelecteds;
use App\Filament\Resources\Selecteds\Pages\ViewSelected;
use App\Filament\Resources\Selecteds\Schemas\SelectedForm;
use App\Filament\Resources\Selecteds\Schemas\SelectedInfolist;
use App\Filament\Resources\Selecteds\Tables\SelectedsTable;
use App\Models\Selected;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SelectedResource extends Resource
{
    protected static ?string $model = Selected::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup = 'Career Management';
    protected static ?string $recordTitleAttribute = 'selected';

    public static function form(Schema $schema): Schema
    {
        return SelectedForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SelectedInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SelectedsTable::configure($table);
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
            'index' => ListSelecteds::route('/'),
            'create' => CreateSelected::route('/create'),
            'view' => ViewSelected::route('/{record}'),
            'edit' => EditSelected::route('/{record}/edit'),
        ];
    }
}
