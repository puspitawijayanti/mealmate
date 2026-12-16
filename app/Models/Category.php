<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'icon', 'color', 'description'])]
class Category extends Model
{
    /** Bootstrap Icons yang bisa dipilih admin untuk kategori. */
    public const ICONS = [
        'egg-fried' => 'Telur / Sarapan',
        'cup-hot' => 'Minuman Hangat',
        'cup-straw' => 'Minuman Dingin',
        'basket' => 'Bahan / Pasar',
        'fire' => 'Pedas / Panggang',
        'heart-pulse' => 'Sehat',
        'cake2' => 'Kue / Dessert',
        'cookie' => 'Camilan',
        'droplet' => 'Berkuah',
        'tree' => 'Sayuran',
        'water' => 'Seafood',
        'star' => 'Favorit',
    ];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }
}
