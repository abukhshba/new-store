<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Details')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (string $operation, $state, $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                                TextInput::make('slug')
                                    ->disabled()
                                    ->dehydrated()
                                    ->required()
                                    ->unique(ignoreRecord: true),
                                RichEditor::make('description')
                                    ->columnSpanFull(),
                            ])
                            ->columnSpan(2),

                        Section::make('Status & Category')
                            ->schema([
                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload(),
                                Toggle::make('is_active')
                                    ->label('Visible to Customers')
                                    ->default(true),
                                Toggle::make('is_featured')
                                    ->label('Feature on Homepage')
                                    ->default(false),
                                DateTimePicker::make('published_at')
                                    ->label('Publishing Date'),
                            ])
                            ->columnSpan(1),

                        Section::make('Pricing & Inventory')
                            ->schema([
                                TextInput::make('base_price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$')
                                    ->helperText('Price in dollars (will be stored as cents)'),
                                TextInput::make('sku')
                                    ->label('Base SKU')
                                    ->unique(ignoreRecord: true),
                                TextInput::make('barcode'),
                            ])
                            ->columnSpan(2),

                        Section::make('Images')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('gallery')
                                    ->collection('gallery')
                                    ->disk('public')
                                    ->multiple()
                                    ->reorderable(),
                            ])
                            ->columnSpanFull(),
            ]);
    }
}
