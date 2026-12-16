<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['week_start', 'name', 'quantity', 'unit', 'estimated_price', 'note', 'source', 'is_purchased', 'purchased_at'])]
class ShoppingItem extends Model
{
    protected function casts(): array
    {
        return [
            'week_start' => 'date',
            'quantity' => 'float',
            'estimated_price' => 'integer',
            'is_purchased' => 'boolean',
            'purchased_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
