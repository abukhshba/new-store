<?php

namespace App\Filament\Resources\Products\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VariationsRelationManager extends RelationManager
{
    protected static string $relationship = 'variations';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Display Name (e.g. Red / XL)')
                    ->required(),
                KeyValue::make('attributes')
                    ->label('Attributes')
                    ->keyLabel('Type (e.g. Color, Size)')
                    ->valueLabel('Value (e.g. Red, XL)')
                    ->reorderable()
                    ->columnSpanFull(),
                TextInput::make('sku')
                    ->label('SKU')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('price_adjustment')
                    ->label('Price Adjustment')
                    ->numeric()
                    ->prefix('$')
                    ->default(0)
                    ->helperText('Amount to add to base price in dollars'),
                TextInput::make('stock_quantity')
                    ->label('Stock')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Display Name')
                    ->searchable(),
                TextColumn::make('attributes')
                    ->badge()
                    ->separator(',')
                    ->formatStateUsing(fn ($state) => collect($state)->map(fn ($v, $k) => "{$k}: {$v}")->join(', '))
                    ->searchable(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('price_adjustment')
                    ->money('USD', divideBy: 100)
                    ->sortable(),
                TextColumn::make('stock_quantity')
                    ->label('In Stock')
                    ->numeric()
                    ->sortable()
                    ->color(fn ($state) => $state < 5 ? 'danger' : ($state < 20 ? 'warning' : 'success')),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
