<?php

namespace App\Filament\Resources\Links\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),
                Textarea::make('original_url')
                    ->required()
                    ->columnSpanFull()
                    ->url(),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(16)
                    ->helperText('6–12 base62 символов; авто-генерация через /links/create.'),
            ]);
    }
}
