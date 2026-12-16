<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'category_id', 'name', 'description', 'instructions', 'prep_time', 'servings',
    'calories', 'difficulty', 'estimated_cost', 'image', 'is_public',
])]
class Recipe extends Model
{
    public const DIFFICULTIES = [
        'mudah' => 'Mudah',
        'sedang' => 'Sedang',
        'sulit' => 'Sulit',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'prep_time' => 'integer',
            'servings' => 'integer',
            'calories' => 'integer',
            'estimated_cost' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class);
    }

    public function mealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class);
    }

    /** Resep milik user tersebut ditambah resep publik dari komunitas. */
    public function scopeAvailableTo(Builder $query, User $user): Builder
    {
        return $query->where(fn (Builder $q) => $q->where('user_id', $user->id)->orWhere('is_public', true));
    }

    public function recalculateCost(): void
    {
        $this->update(['estimated_cost' => (int) $this->ingredients()->sum('price')]);
    }

    public function costPerServing(): int
    {
        return (int) round($this->estimated_cost / max($this->servings, 1));
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image ? Storage::disk('public')->url($this->image) : null);
    }

    protected function difficultyLabel(): Attribute
    {
        return Attribute::get(fn () => self::DIFFICULTIES[$this->difficulty] ?? ucfirst($this->difficulty));
    }

    /** Langkah memasak, satu langkah per baris. */
    protected function steps(): Attribute
    {
        return Attribute::get(fn () => collect(preg_split('/\r\n|\r|\n/', (string) $this->instructions))
            ->map(fn (string $line) => trim(preg_replace('/^\d+[\.\)]\s*/', '', trim($line))))
            ->filter()
            ->values());
    }
}
