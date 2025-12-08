<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn; // ✅ You need this!
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\ToggleColumn; // <-- correct import
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\SelectColumn; // ✅ Import this




class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                        TextColumn::make('name'),
                           ToggleColumn::make('is_active')
                            ->label('Is Active')
                            ->onColor('success')
                            ->offColor('danger')
                            ->inline(false),
                             TextColumn::make('email')
                            ->label('email'),
                           SelectColumn::make('role')
                            ->label('User Role')
                            ->options([
                                0 => 'User',
                                1 => 'Admin',
                                2 => 'Recruiter',
                            ]),
                   


            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
