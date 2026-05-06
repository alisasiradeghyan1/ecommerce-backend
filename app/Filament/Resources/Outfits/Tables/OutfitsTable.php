<?php

namespace App\Filament\Resources\Outfits\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OutfitsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('image_url'),


            TextColumn::make('items_count')
                ->counts('items')
                ->label('Products'),

            TextColumn::make('created_at')
                ->dateTime(),
        ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
