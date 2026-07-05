<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->minLength(8)
                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->helperText('Leave blank to keep the current password when editing.'),
                DateTimePicker::make('email_verified_at')
                    ->label('Verified at')
                    ->placeholder('Unverified'),
                Toggle::make('is_admin')
                    ->label('Administrator')
                    ->helperText(fn ($record) => $record && $record->id === auth()->id()
                        ? 'You cannot revoke your own admin access.'
                        : 'Admins can access /admin.')
                    ->default(false)
                    ->inline(false)
                    ->disabled(fn ($record) => $record !== null && $record->id === auth()->id())
                    ->dehydrated(fn ($record) => $record === null || $record->id !== auth()->id()),
            ]);
    }
}
