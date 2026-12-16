<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Menyusun daftar belanja dari bahan-bahan semua menu di meal planner pada satu minggu.
 * Bahan yang sama (nama + satuan) digabung, jumlah & harga disesuaikan dengan porsi.
 */
class ShoppingListGenerator
{
    /** Satuan sendok dibulatkan ke kelipatan 0,5. */
    private const SPOON_UNITS = ['sdm', 'sdt'];

    /** Satuan timbangan/takaran yang boleh pecahan. Satuan lain (buah, butir, ikat...) dibulatkan ke atas. */
    private const MEASURED_UNITS = ['gram', 'gr', 'g', 'kg', 'ml', 'liter', 'l', 'ons'];

    /**
     * @return array{meals: int, items: int}
     */
    public function generate(User $user, Carbon $weekStart): array
    {
        $week = $weekStart->toDateString();

        $plans = $user->mealPlans()
            ->with('recipe.ingredients')
            ->whereBetween('plan_date', [$week, $weekStart->copy()->endOfWeek()->toDateString()])
            ->get();

        if ($plans->isEmpty()) {
            return ['meals' => 0, 'items' => 0];
        }

        $aggregated = [];

        foreach ($plans as $plan) {
            $ratio = $plan->servingRatio();

            foreach ($plan->recipe->ingredients as $ingredient) {
                $key = $this->key($ingredient->name, $ingredient->unit);

                $aggregated[$key] ??= ['name' => Str::ucfirst(trim($ingredient->name)), 'unit' => $ingredient->unit, 'quantity' => 0, 'price' => 0];
                $aggregated[$key]['quantity'] += ($ingredient->quantity ?? 0) * $ratio;
                $aggregated[$key]['price'] += $ingredient->price * $ratio;
            }
        }

        DB::transaction(function () use ($user, $week, &$aggregated) {
            // Hasil generate sebelumnya yang belum dibeli diganti dengan hasil terbaru
            $user->shoppingItems()->where('week_start', $week)->where('source', 'meal_plan')->where('is_purchased', false)->delete();

            $alreadyBought = $user->shoppingItems()->where('week_start', $week)->where('is_purchased', true)
                ->get()
                ->map(fn ($item) => $this->key($item->name, $item->unit))
                ->all();

            $aggregated = array_diff_key($aggregated, array_flip($alreadyBought));

            foreach ($aggregated as $row) {
                $user->shoppingItems()->create([
                    'week_start' => $week,
                    'name' => $row['name'],
                    'unit' => $row['unit'],
                    'quantity' => $this->roundQuantity($row['quantity'], $row['unit']),
                    'estimated_price' => (int) (ceil($row['price'] / 500) * 500),
                    'source' => 'meal_plan',
                ]);
            }
        });

        return ['meals' => $plans->count(), 'items' => count($aggregated)];
    }

    /** Bulatkan jumlah agar wajar dibeli: 13,33 buah -> 14 buah, 0,67 sdt -> 1 sdt, 333,3 gram -> 335 gram. */
    private function roundQuantity(float $quantity, ?string $unit): ?float
    {
        if ($quantity <= 0) {
            return null;
        }

        return match (true) {
            in_array(Str::lower((string) $unit), self::SPOON_UNITS, true) => ceil($quantity * 2) / 2,
            in_array(Str::lower((string) $unit), self::MEASURED_UNITS, true) => $quantity >= 10 ? ceil($quantity / 5) * 5 : round($quantity, 1),
            default => ceil(round($quantity, 2)),
        };
    }

    private function key(string $name, ?string $unit): string
    {
        return Str::lower(trim($name)).'|'.Str::lower(trim((string) $unit));
    }
}
