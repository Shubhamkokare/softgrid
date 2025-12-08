<?php

namespace App\Filament\Resources\Jobs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use GrahamCampbell\ResultType\Success;
use PhpParser\Node\Stmt\Label;
use Filament\Forms\Components\select;
use Symfony\Contracts\Service\Attribute\Required;

class JobForm
{
    public static function configure(Schema $schema): Schema
    {
        
        return $schema
            ->components([
                TextInput::make('title')
                ->placeholder("Inter Post Name")
                    ->required(),                
                TextInput::make('location')
                ->placeholder("Inter Company Loaction ")
                    ->default(null)
                    ->required(),
                TextInput::make('salary')
                    ->numeric()
                    ->default(null),
                    Textinput::make('company')
                    ->placeholder("Inter Your Company Name")
                    ->required(),
                    select::make('level')
                    ->label('Experience Level')
                    ->options([
                        'entry'=>"Entry Level",
                        'min'=>"Mid Level",
                        'senior'=>"Senior Level",

                    ])
                    ->required(),
                    select::make('type')
                    ->label('job Type')
                    ->options([
                        'full'=>"Full Time",
                        'Internship'=>"Internship",
                        'part_time'=>"Part Time",
                        'current'=>"Current",
                    ])
                    ->searchable()
                    ->required(),
                  
            
                    TextInput::make('responsibilities')
                    ->required(),
                    TextInput::make('qualifications')
                    ->required(),
                    Toggle::make('is_active')
                    ->label('Activate Job')
                    ->default(true)
                    ->inline(false)
                   ,
                    Textarea::make('description')
                    ->required()
                    ->default(null)
                    ->columnSpanFull(),


            ]);
    }
}
