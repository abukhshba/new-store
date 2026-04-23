<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ProductVariation extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeInStock(Builder $query, int $quantity = 1): void
    {
        $query->where('stock_quantity', '>=', $quantity);
    }
}
