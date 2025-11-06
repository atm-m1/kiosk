<?php

namespace App\Filament\Lobby\Resources\Products;

use App\Filament\Lobby\Resources\Products\Pages\CreateProduct;
use App\Filament\Lobby\Resources\Products\Pages\EditProduct;
use App\Filament\Lobby\Resources\Products\Pages\ListProducts;
use App\Filament\Lobby\Resources\Products\Pages\ViewProduct;
use App\Filament\Lobby\Resources\Products\Schemas\ProductForm;
use App\Filament\Lobby\Resources\Products\Schemas\ProductInfolist;
use App\Filament\Lobby\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?int $navigationSort = 1;
    protected static string|BackedEnum|null $navigationIcon = 'myicon-chip';
    protected static ?string $navigationLabel = 'Products';
    protected static string|UnitEnum|null $navigationGroup = 'Funnel';
    protected static ?string $recordTitleAttribute = 'description';

    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProductInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'view' => ViewProduct::route('/{record}'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
