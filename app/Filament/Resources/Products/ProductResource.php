<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Pages\ViewProduct;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static string|UnitEnum|null $navigationGroup = 'المتجر';

    protected static ?string $modelLabel = 'منتج';

    protected static ?string $pluralModelLabel = 'المنتجات';

    protected static ?string $navigationLabel = 'المنتجات';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('بيانات المنتج')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('اسم المنتج')
                            ->required()
                            ->maxLength(255),
                        Select::make('category')
                            ->label('التصنيف')
                            ->relationship('categoryRecord', 'name')
                            ->searchable()
                            ->preload()
                            ->exists('categories', 'id')
                            ->required(),
                        TextInput::make('price')
                            ->label('السعر')
                            ->numeric()
                            ->step('0.01')
                            ->minValue(0)
                            ->maxValue(99999999.99)
                            ->rule('decimal:0,2')
                            ->required(),
                        TextInput::make('quantity')
                            ->label('الكمية')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(4294967295)
                            ->default(0)
                            ->required(),
                        Textarea::make('description')
                            ->label('الوصف')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')->label('المعرّف')->numeric(),
                TextEntry::make('name')->label('اسم المنتج'),
                TextEntry::make('categoryRecord.name')->label('التصنيف')->placeholder('—'),
                TextEntry::make('price')->label('السعر')->numeric(decimalPlaces: 2),
                TextEntry::make('quantity')->label('الكمية')->numeric(),
                TextEntry::make('description')->label('الوصف')->placeholder('—'),
                TextEntry::make('created_at')->label('تاريخ الإنشاء')->dateTime(),
                TextEntry::make('updated_at')->label('آخر تحديث')->dateTime(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('اسم المنتج')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('categoryRecord.name')
                    ->label('التصنيف')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('price')
                    ->label('السعر')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('quantity')
                    ->label('الكمية')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('categoryRecord')
                    ->label('التصنيف')
                    ->relationship('categoryRecord', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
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
