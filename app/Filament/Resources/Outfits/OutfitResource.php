<?php

namespace App\Filament\Resources\Outfits;

use App\Filament\Resources\Outfits\Pages\CreateOutfit;
use App\Filament\Resources\Outfits\Pages\EditOutfit;
use App\Filament\Resources\Outfits\Pages\ListOutfits;
use App\Filament\Resources\Outfits\Tables\OutfitsTable;
use App\Models\Outfit\Outfit;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OutfitResource extends Resource
{
    protected static ?string $model = Outfit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Outfit';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->image()
                ->directory('outfits')
                ->disk('public'),

            Repeater::make('items')
                ->relationship()
                ->schema([

                    Select::make('category_id')
                        ->label('Category')
                        ->options(\App\Models\Category::pluck('title', 'id'))
                        ->searchable()
                        ->live()
                        ->dehydrated(false),

                    Select::make('product_id')
                        ->label('Product')
                        ->options(function (callable $get) {
                            $categoryId = $get('category_id');

                            if (!$categoryId) {
                                return [];
                            }

                            return \App\Models\Product::query()
                                ->where('category_id', $categoryId)
                                ->pluck('title', 'id');
                        })
                        ->searchable()
                        ->required(),
                ])
                ->columns(2)
                ->addActionLabel('Add product to outfit'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return OutfitsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOutfits::route('/'),
            'create' => CreateOutfit::route('/create'),
            'edit' => EditOutfit::route('/{record}/edit'),
        ];
    }
}
