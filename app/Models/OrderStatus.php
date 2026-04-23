<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;

class OrderStatus extends Model
{
    use Sushi;

    protected $rows = [
        [
            'id' => 1,
            'name' => 'Pending',
            'slug' => 'pending',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
        ],
        [
            'id' => 2,
            'name' => 'Processing',
            'slug' => 'processing',
            'color' => 'info',
            'icon' => 'heroicon-o-arrow-path',
        ],
        [
            'id' => 3,
            'name' => 'Shipped',
            'slug' => 'shipped',
            'color' => 'warning',
            'icon' => 'heroicon-o-truck',
        ],
        [
            'id' => 4,
            'name' => 'Delivered',
            'slug' => 'delivered',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
        ],
        [
            'id' => 5,
            'name' => 'Cancelled',
            'slug' => 'cancelled',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
        ],
    ];

    public function getIncrementing(): bool
    {
        return false;
    }
}
