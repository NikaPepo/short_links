<?php

namespace App\Filament\Resources\LinkClicks\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LinkClicksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('link.slug')
                    ->label('Ссылка')
                    ->formatStateUsing(fn ($state) => $state ? url('/').'/'.$state : '—')
                    ->searchable(),
                TextColumn::make('link.user.name')
                    ->label('Владелец')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('user_agent')
                    ->label('User-Agent')
                    ->limit(50)
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('clicked_at')
                    ->label('Когда')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('clicked_at', 'desc')
            ->filters([
                SelectFilter::make('link_id')
                    ->relationship('link', 'slug')
                    ->label('Ссылка')
                    ->searchable(),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
