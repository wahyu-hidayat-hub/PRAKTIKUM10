<?php

namespace App\Filament\Resources\Categories;
use BackedEnum;
use App\Models\Category;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Support\Icons\HeroIcon;
use Filament\Resources\Resources\Categories\Pages\EditCategory;
use Filament\Resources\Resources\Categories\Pages\ViewCategory;
use Filament\Resources\Resources\Categories\Pages\CreateCategory;
use Filament\Resources\Resources\Categories\Pages\ListCategories;
use Filament\Resources\Resources\Categories\Schemas\CategoryForm;
use Filament\Resources\Resources\Categories\Tables\CategoriesTable;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationLabel = 'Category';

    protected static ?string $navigationIcon = HeroIcon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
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
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
            'view' => ViewCategory::route('/{record}'),
        ];
    }
}