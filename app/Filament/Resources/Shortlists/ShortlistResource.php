<?php

namespace App\Filament\Resources\Shortlists;

use App\Filament\Resources\Shortlists\Pages\CreateShortlist;
use App\Filament\Resources\Shortlists\Pages\EditShortlist;
use App\Filament\Resources\Shortlists\Pages\ListShortlists;
use App\Filament\Resources\Shortlists\Pages\ViewShortlist;
use App\Filament\Resources\Shortlists\Schemas\ShortlistForm;
use App\Filament\Resources\Shortlists\Schemas\ShortlistInfolist;
use App\Filament\Resources\Shortlists\Tables\ShortlistsTable;
use App\Models\Shortlist;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ShortlistResource extends Resource
{
    protected static ?string $model = Shortlist::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string | \UnitEnum | null $navigationGroup = 'Career Management';

    protected static ?string $recordTitleAttribute = 'Shortlist';

    public static function form(Schema $schema): Schema
    {
        return ShortlistForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ShortlistInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShortlistsTable::configure($table);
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
            'index' => ListShortlists::route('/'),
            'create' => CreateShortlist::route('/create'),
            'view' => ViewShortlist::route('/{record}'),
            'edit' => EditShortlist::route('/{record}/edit'),
        ];
    }
}
