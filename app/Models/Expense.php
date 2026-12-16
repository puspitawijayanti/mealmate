<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'category', 'amount', 'spent_at', 'notes'])]
class Expense extends Model
{
    public const CATEGORIES = [
        'bahan_makanan' => 'Belanja Bahan',
        'makan_di_luar' => 'Makan di Luar',
        'jajan' => 'Jajan & Minuman',
        'lainnya' => 'Lainnya',
    ];

    public const CATEGORY_COLORS = [
        'bahan_makanan' => '#10b981',
        'makan_di_luar' => '#f97316',
        'jajan' => '#8b5cf6',
        'lainnya' => '#64748b',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'spent_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn () => self::CATEGORIES[$this->category] ?? $this->category);
    }

    protected function categoryColor(): Attribute
    {
        return Attribute::get(fn () => self::CATEGORY_COLORS[$this->category] ?? '#64748b');
    }
}
