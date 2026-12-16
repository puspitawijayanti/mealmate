<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShoppingListGenerator
{
    public function __construct(
        private UnitConverter $converter
    ) {}

    /**
     * Generate daftar belanja berdasarkan:
     * 1. Kebutuhan Meal Planner minggu terpilih.
     * 2. Seluruh stok My Pantry milik user.
     * @return array{
     * }
     */
    public function generate(User $user, Carbon $weekStart): array
    {
        $week = $weekStart->toDateString();

        // STEP 1: Ambil seluruh menu pada minggu terpilih.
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

        // STEP 2: Gabungkan kebutuhan bahan dari seluruh resep. Semua jumlah dikonversi ke satuan dasar.
        $requirements = [];

        foreach ($plans as $plan) {
            $ratio = $plan->servingRatio();

            foreach ($plan->recipe->ingredients as $ingredient) {
                if ($ingredient->quantity === null || $ingredient->quantity <= 0) {continue;}
                $name = Str::ucfirst(trim($ingredient->name));
                $converted = $this->converter->toBase(
                    (float) $ingredient->quantity * $ratio,
                    $ingredient->unit
                );

                $key = $this->converter->matchingKey(
                    $ingredient->name,
                    $ingredient->unit
                );

                if (! isset($requirements[$key])) {
                    $requirements[$key] = [
                        'name' => $name,
                        'normalized_name' => $this->converter
                            ->normalizeName($ingredient->name),
                        'dimension' => $converted['dimension'],
                        'quantity_base' => 0,
                        'unit' => $converted['display_unit'],
                        'base_unit' => $converted['base_unit'],
                        'price' => 0,
                    ];
                }

                $requirements[$key]['quantity_base'] +=
                    $converted['quantity'];

                $requirements[$key]['price'] +=
                    $ingredient->price * $ratio;
            }
        }

        // STEP 3: Ambil SEMUA stok Pantry milik user. Tidak dibatasi minggu atau tanggal.
        $pantryItems = $user->pantryItems()->get();
        $pantryStock = [];

        foreach ($pantryItems as $pantry) {
            if ($pantry->quantity <= 0) {
                continue;
            }

            $converted = $this->converter->toBase(
                (float) $pantry->quantity,
                $pantry->unit
            );

            $key = $this->converter->matchingKey(
                $pantry->name,
                $pantry->unit
            );

            $pantryStock[$key] ??= 0;
            $pantryStock[$key] += $converted['quantity'];
        }
        
        // STEP 4: Hitung kebutuhan yang belum tersedia.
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
            
            // Semua kebutuhan sudah tersedia. Tidak perlu masuk Shopping List.
            if ($remaining <= 0.000001) {
                $covered++;
                continue;
            }


            // Ubah jumlah kekurangan kembali ke satuan yang digunakan resep.
            $displayQuantity = $this->converter->fromBase(
                $remaining,
                $requirement['unit']
            );

            // Hitung harga secara proporsional berdasarkan jumlah yang perlu dibeli.
            $shortageRatio = $needed > 0
                ? min(1, $remaining / $needed)
                : 0;

            $estimatedPrice = (int) (
                ceil(
                    ($requirement['price'] * $shortageRatio) / 500
                ) * 500
            );

            // Catatan sumber stok Pantry.
            $note = null;

            if ($available > 0) {
                $availableDisplay = $this->converter->fromBase(
                    $available,
                    $requirement['unit']
                );

                $note = 'Stok pantry: '
                    . $this->formatQuantity($availableDisplay)
                    . ' '
                    . $requirement['unit'];
            }

            $shoppingItems[$key] = [
                'name' => $requirement['name'],
                'unit' => $requirement['unit'],
                'quantity' => round($displayQuantity, 2),
                'estimated_price' => $estimatedPrice,
                'note' => $note,
            ];
        }

        // STEP 5: Simpan hasil ke database. Item yang sudah dibeli tidak dihapus. Item generated yang belum dibeli diperbarui.
        DB::transaction(function () use (
            $user,
            $week,
            &$shoppingItems
        ) {
            $user->shoppingItems()
                ->where('week_start', $week)
                ->where('source', 'meal_plan')
                ->where('is_purchased', false)
                ->delete();

            $alreadyBought = $user->shoppingItems()
                ->where('week_start', $week)
                ->where('is_purchased', true)
                ->get()
                ->map(fn ($item) => $this->converter->matchingKey(
                    $item->name,
                    $item->unit
                ))
                ->all();

            $shoppingItems = array_diff_key(
                $shoppingItems,
                array_flip($alreadyBought)
            );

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

    private function formatQuantity(float $quantity): string
    {
        return rtrim(
            rtrim(number_format($quantity, 2, '.', ''), '0'),
            '.'
        );
    }
}