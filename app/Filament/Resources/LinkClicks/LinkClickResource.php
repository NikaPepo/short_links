<?php

namespace App\Filament\Resources\LinkClicks;

use App\Filament\Resources\LinkClicks\Pages\ListLinkClicks;
use App\Filament\Resources\LinkClicks\Tables\LinkClicksTable;
use App\Models\LinkClick;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LinkClickResource extends Resource
{
    protected static ?string $model = LinkClick::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCursorArrowRays;

    protected static ?string $modelLabel = 'Переход';

    protected static ?string $pluralModelLabel = 'Все переходы';

    protected static ?string $navigationLabel = 'Все переходы';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return LinkClicksTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLinkClicks::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
