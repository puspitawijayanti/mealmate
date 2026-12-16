<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PantryItem extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'quantity',
        'unit',
        'minimum_stock',
        'expiry_date',
        'location',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'minimum_stock' => 'decimal:2',
            'expiry_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->minimum_stock > 0
            && (float) $this->quantity <= (float) $this->minimum_stock;
    }

    public function isExpired(): bool
    {
        return $this->expiry_date !== null
            && $this->expiry_date->isBefore(today());
    }

    public function isExpiringSoon(): bool
    {
        return $this->expiry_date !== null
            && ! $this->isExpired()
            && $this->expiry_date->lte(today()->addDays(7));
    }

    public function stockStatus(): string
    {
        if ($this->isExpired()) {
            return 'Kedaluwarsa';
        }

        if ($this->isExpiringSoon()) {
            return 'Segera kedaluwarsa';
        }

        if ($this->isLowStock()) {
            return 'Stok menipis';
        }

        return 'Aman';
    }
}