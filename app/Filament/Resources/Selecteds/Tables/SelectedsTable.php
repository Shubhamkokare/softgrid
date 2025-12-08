<?php

namespace App\Filament\Resources\Selecteds\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class SelectedsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                  TextColumn::make('user.name')
                    ->label('Candidate Name')
                    ->sortable()
                    ->searchable(),              
                     TextColumn::make('job.title')
                    ->label('Job Name')
                    ->sortable()
                    ->searchable(),         
                     TextColumn::make('documents'),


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
