<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\components\TextInput;
use Filament\Forms\Components\Select;


class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                ->required(),
                TextInput::make('email')
                ->required()
                ->unique(),
                TextInput::make('password')
                ->required(),
                select::make('Role')
                ->options(
                    [
                        'admin'=>"Admin",
                        'user'=>"user",
                        'recruiter'=>"Recruiter",
                    ]
                )
                ->required(),
                Toggle::make('is_active')
                ->default(true),
            ]);
    }
}
