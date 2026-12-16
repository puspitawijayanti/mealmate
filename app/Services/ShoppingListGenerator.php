<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShoppingListGenerator
{
    public function __construct(
        private UnitConverter $converter,
        private PurchaseCatalog $catalog
    ) {}

    /**
     * Kebutuhan bahan meal planner seminggu dikurangi stok pantry, dibulatkan ke satuan beli.
     *
     * @return array{meals: int, items: int, covered: int, matched: int}
     */
    public function generate(User $user, Carbon $weekStart): array
    {
        $week = $weekStart->toDateString();

        $plans = $user->mealPlans()
            ->with('recipe.ingredients')
            ->whereBetween('plan_date', [
                $week,
                $weekStart->copy()->endOfWeek()->toDateString(),
            ])
            ->get();

        if ($plans->isEmpty()) {
            return [
                'meals' => 0,
                'items' => 0,
                'covered' => 0,
                'matched' => 0,
            ];
        }

        // Jumlahkan kebutuhan dalam satuan dasar (gram, ml, buah)
        $requirements = [];

        foreach ($plans as $plan) {
            $ratio = $plan->servingRatio();

            foreach ($plan->recipe->ingredients as $ingredient) {
                if ($ingredient->quantity === null || $ingredient->quantity <= 0) {
                    continue;
                }

                $converted = $this->catalog->toBase(
                    $ingredient->name,
                    (float) $ingredient->quantity * $ratio,
                    $ingredient->unit
                );

                $key = $this->key($ingredient->name, $converted['dimension']);

                $requirements[$key] ??= [
                    'name' => Str::ucfirst(trim($ingredient->name)),
                    'quantity_base' => 0,
                    'base_unit' => $converted['base_unit'],
                    'recipe_unit' => $this->converter->normalizeUnit($ingredient->unit),
                    'price' => 0,
                    'spoon_only' => true,
                ];

                $requirements[$key]['quantity_base'] += $converted['quantity'];
                $requirements[$key]['price'] += $ingredient->price * $ratio;
                $requirements[$key]['spoon_only'] = $requirements[$key]['spoon_only']
                    && $this->catalog->isSpoon($ingredient->unit);
            }
        }

        $pantryStock = [];

        foreach ($user->pantryItems()->get() as $pantry) {
            if ($pantry->quantity <= 0) {
                continue;
            }

            $converted = $this->catalog->toBase($pantry->name, (float) $pantry->quantity, $pantry->unit);
            $key = $this->key($pantry->name, $converted['dimension']);

            $pantryStock[$key] ??= 0;
            $pantryStock[$key] += $converted['quantity'];
        }

        $shoppingItems = [];
        $covered = 0;
        $matched = 0;

        foreach ($requirements as $key => $requirement) {
            $needed = $requirement['quantity_base'];
            $available = $pantryStock[$key] ?? 0;

            if ($available > 0) {
                $matched++;
            }

            $remaining = max(0, $needed - $available);

            if ($remaining <= 0.000001) {
                $covered++;

                continue;
            }

            $unitPrice = $requirement['price'] / $needed;

            $purchase = $this->catalog->purchase(
                $requirement['name'],
                $remaining,
                $requirement['base_unit'],
                $unitPrice,
                $requirement['spoon_only'],
                $requirement['recipe_unit']
            );

            $describe = fn (float $quantity) => $this->catalog->describe(
                $quantity,
                $requirement['base_unit'],
                $requirement['spoon_only'],
                $requirement['recipe_unit']
            );

            $note = 'Butuh '.$describe($needed);

            if ($available > 0) {
                $note .= ', stok pantry '.$describe($available);
            }

            $shoppingItems[$this->converter->normalizeName($requirement['name'])] = [
                'name' => $requirement['name'],
                'unit' => $purchase['unit'],
                'quantity' => $purchase['quantity'],
                'estimated_price' => $purchase['price'],
                'note' => $note,
            ];
        }

        DB::transaction(function () use ($user, $week, &$shoppingItems) {
            $user->shoppingItems()
                ->where('week_start', $week)
                ->where('source', 'meal_plan')
                ->where('is_purchased', false)
                ->delete();

            // Bahan yang sudah dibeli minggu ini tidak dimasukkan lagi
            $alreadyBought = $user->shoppingItems()
                ->where('week_start', $week)
                ->where('is_purchased', true)
                ->pluck('name')
                ->map(fn ($name) => $this->converter->normalizeName($name))
                ->all();

            $shoppingItems = array_diff_key($shoppingItems, array_flip($alreadyBought));

            foreach ($shoppingItems as $item) {
                $user->shoppingItems()->create([
                    'week_start' => $week,
                    'name' => $item['name'],
                    'unit' => $item['unit'],
                    'quantity' => $item['quantity'],
                    'estimated_price' => $item['estimated_price'],
                    'note' => $item['note'],
                    'source' => 'meal_plan',
                    'is_purchased' => false,
                ]);
            }
        });

        return [
            'meals' => $plans->count(),
            'items' => count($shoppingItems),
            'covered' => $covered,
            'matched' => $matched,
        ];
    }

    private function key(string $name, string $dimension): string
    {
        return $this->converter->normalizeName($name).'|'.$dimension;
    }
}
