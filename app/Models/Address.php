<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the full formatted address.
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->building ? __('Building') . ' ' . $this->building : null,
            $this->apartment ? __('Apt') . ' ' . $this->apartment : null,
            $this->street,
            $this->town,
            $this->city,
            $this->governorate,
        ]);

        return implode(', ', $parts);
    }
}
