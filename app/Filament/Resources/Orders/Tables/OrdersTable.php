<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),
                TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('shipping_address.shipping_name')
                    ->label('Recipient')
                    ->searchable(),
                TextColumn::make('shipping_address.shipping_phone')
                    ->label('Phone')
                    ->searchable(),
                TextColumn::make('status.name')
                    ->badge()
                    ->color(fn ($record): string => $record->status->color ?? 'gray')
                    ->searchable(),
                TextColumn::make('total_amount')
                    ->money('EGP', divideBy: 100)
                    ->sortable(),
                TextColumn::make('placed_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status_id')
                    ->label('Status')
                    ->relationship('status', 'name'),
            ])
            ->recordActions([
                Action::make('changeStatus')
                    ->label(__('Change Status'))
                    ->icon('heroicon-m-arrow-path')
                    ->color('warning')
                    ->form([
                        \Filament\Forms\Components\Select::make('status_id')
                            ->label(__('New Status'))
                            ->options(\App\Models\OrderStatus::all()->pluck('name', 'id'))
                            ->required()
                            ->default(fn ($record) => $record->status_id),
                    ])
                    ->action(function ($record, array $data): void {
                        $record->update([
                            'status_id' => $data['status_id'],
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title(__('Order status updated'))
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
