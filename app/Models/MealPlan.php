<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['recipe_id', 'plan_date', 'meal_type', 'servings', 'notes', 'is_done'])]
class MealPlan extends Model
{
    public const MEAL_TYPES = [
        'sarapan' => 'Sarapan',
        'makan_siang' => 'Makan Siang',
        'makan_malam' => 'Makan Malam',
        'camilan' => 'Camilan',
    ];

    public const MEAL_ICONS = [
        'sarapan' => 'sunrise',
        'makan_siang' => 'sun',
        'makan_malam' => 'moon-stars',
        'camilan' => 'cookie',
    ];

    protected function casts(): array
    {
        return [
            'plan_date' => 'date',
            'servings' => 'integer',
            'is_done' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    /** Perbandingan porsi rencana terhadap porsi resep asli. */
    public function servingRatio(): float
    {
        return $this->servings / max($this->recipe->servings, 1);
    }

    /** Estimasi biaya disesuaikan dengan jumlah porsi yang direncanakan (dibulatkan ke Rp100). */
    protected function estimatedCost(): Attribute
    {
        return Attribute::get(fn () => (int) round($this->recipe->estimated_cost * $this->servingRatio() / 100) * 100);
    }

    protected function mealTypeLabel(): Attribute
    {
        return Attribute::get(fn () => self::MEAL_TYPES[$this->meal_type] ?? $this->meal_type);
    }
}
