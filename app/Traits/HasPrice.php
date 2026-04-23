<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasPrice
{
    protected function priceInDollars(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => isset($attributes['price']) ? $attributes['price'] / 100 : 0,
            set: fn (mixed $value) => ['price' => (int) round($value * 100)],
        );
    }
    
    protected function basePriceInDollars(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => isset($attributes['base_price']) ? $attributes['base_price'] / 100 : 0,
            set: fn (mixed $value) => ['base_price' => (int) round($value * 100)],
        );
    }
}
