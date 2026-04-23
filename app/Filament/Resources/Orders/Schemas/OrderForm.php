<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer & Status')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name'),
                        TextInput::make('order_number')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('status_id')
                            ->label('Order Status')
                            ->relationship('status', 'name')
                            ->required(),
                        DateTimePicker::make('placed_at')
                            ->disabled(),
                    ]),

                Section::make('Shipping Address Details')
                    ->description('Full shipping recipient and address snapshot')
                    ->columns(2)
                    ->schema([
                        TextInput::make('shipping_address.shipping_name')
                            ->label('Recipient Name')
                            ->required(),
                        TextInput::make('shipping_address.shipping_phone')
                            ->label('Recipient Phone')
                            ->required(),
                        TextInput::make('shipping_address.governorate')
                            ->label('Governorate')
                            ->required(),
                        TextInput::make('shipping_address.city')
                            ->label('City')
                            ->required(),
                        TextInput::make('shipping_address.town')
                            ->label('Town'),
                        TextInput::make('shipping_address.street')
                            ->label('Street')
                            ->required(),
                        TextInput::make('shipping_address.building')
                            ->label('Building'),
                        TextInput::make('shipping_address.apartment')
                            ->label('Apartment'),
                        Textarea::make('shipping_address.address_details')
                            ->label('Additional Details')
                            ->columnSpanFull(),
                        Textarea::make('shipping_address.shipping_notes')
                            ->label('Shipping Notes')
                            ->columnSpanFull(),
                    ]),

                Section::make('Order Totals')
                    ->columns(2)
                    ->schema([
                        TextInput::make('total_amount')
                            ->numeric()
                            ->prefix('EGP')
                            ->required(),
                        TextInput::make('shipping_amount')
                            ->numeric()
                            ->prefix('EGP')
                            ->required()
                            ->default(0),
                        Textarea::make('notes')
                            ->label('Order Notes')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
