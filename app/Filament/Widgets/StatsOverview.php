<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $deliveredStatusId = \App\Models\OrderStatus::where('slug', 'delivered')->first()?->id ?? 4;
        $pendingStatusId = \App\Models\OrderStatus::where('slug', 'pending')->first()?->id ?? 1;

        return [
            Stat::make('Total Revenue', 'EGP ' . number_format(Order::where('status_id', $deliveredStatusId)->sum('total_amount') / 100, 2))
                ->description('Total delivered sales')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('New Orders', Order::where('status_id', $pendingStatusId)->count())
                ->description('Orders awaiting processing')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('warning'),
            Stat::make('Low Stock Products', Product::whereHas('variations', fn($q) => $q->where('stock_quantity', '<', 5))->count())
                ->description('Products with variations < 5 units')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
