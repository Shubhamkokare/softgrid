<?php

namespace App\Filament\Resources\Jobs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class JobsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('location')
                    ->searchable()
                   ->grow(false)
                ->extraAttributes(['style' => 'width: 150px']),            
                Textcolumn::make('company')
                ->extraAttributes(['style' => 'width: 150px']),
                textcolumn::make('level')
                ->extraAttributes(['style' => 'width: 150px']),
                TextColumn::make('type'),                            
                TextColumn::make('salary')
                    ->numeric()
                    ->sortable(),
                    ToggleColumn::make('is_active'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                  TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                     TextColumn::make('description')
                         ->searchable()
                         ->grow(false)
                         ->sortable()
                         ->extraAttributes(['style' => 'width: 150px']),
                   TextColumn::make('qualifications')
                    ->grow(false)
                    ->extraAttributes(['style' => 'width: 150px']),

                 TextColumn::make('responsibilities')
                   ->grow(false)
                   ->extraAttributes(['style' => 'width: 150px']),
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
