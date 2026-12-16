<?php

namespace App\Services;

/** Mengubah takaran resep menjadi satuan yang dijual, misalnya 5 sdm kecap manis -> 1 botol. */
class PurchaseCatalog
{
    // [satuan beli, isi per kemasan, satuan isi, harga, konversi khusus]
    private const PACKS = [
        'kecap manis' => ['botol', 135, 'ml', 8000],
        'kecap asin' => ['botol', 133, 'ml', 7000],
        'saus tiram' => ['botol', 133, 'ml', 9000],
        'saus sambal' => ['botol', 135, 'ml', 8000],
        'saus tomat' => ['botol', 135, 'ml', 7000],
        'saus wijen' => ['botol', 150, 'ml', 18000],
        'madu' => ['botol', 150, 'ml', 20000],
        'gula aren cair' => ['botol', 250, 'ml', 15000],
        'minyak goreng' => ['liter', 1000, 'ml', 18000],
        'susu uht' => ['kotak', 250, 'ml', 6500],

        'asam jawa' => ['bungkus', 150, 'ml', 5000],
        'margarin' => ['bungkus', 200, 'ml', 7000],
        'terasi' => ['bungkus', 50, 'ml', 2000],
        'ketumbar bubuk' => ['sachet', 35, 'ml', 2000],
        'pala bubuk' => ['sachet', 25, 'ml', 2500],
        'coklat bubuk' => ['bungkus', 90, 'ml', 8000],
        'kopi bubuk' => ['sachet', 15, 'ml', 1500],
        'koya' => ['bungkus', 90, 'ml', 5000],
        'bawang goreng' => ['bungkus', 150, 'ml', 10000],

        'nasi putih' => ['bungkus', 200, 'g', 4000],
        'jamur tiram' => ['bungkus', 200, 'g', 6000],
        'kembang kol' => ['buah', 500, 'g', 10000],
        'tauge' => ['bungkus', 200, 'g', 3000],
        'melinjo' => ['bungkus', 100, 'g', 5000],
        'jagung manis' => ['buah', 250, 'g', 5000, ['buah' => 250]],
        'oat' => ['bungkus', 200, 'g', 15000],
        'granola' => ['bungkus', 250, 'g', 30000],
        'yoghurt' => ['cup', 100, 'g', 7000],
        'keju cheddar' => ['bungkus', 165, 'g', 20000],
        'mie telur' => ['bungkus', 200, 'g', 6000],
        'bumbu pecel' => ['bungkus', 200, 'g', 12000],
        'tepung beras' => ['bungkus', 500, 'g', 8000],
        'tepung terigu' => ['bungkus', 1000, 'g', 14000],
        'tepung ketan' => ['bungkus', 500, 'g', 9000],
        'tepung tapioka' => ['bungkus', 500, 'g', 8000],

        'teh celup' => ['kotak', 25, 'pcs', 7000],
        'bakso ikan' => ['bungkus', 10, 'pcs', 8000],
        'roti tawar' => ['bungkus', 12, 'lembar', 15000],
        'daun jeruk' => ['ikat', 10, 'lembar', 2000],
        'daun salam' => ['ikat', 10, 'lembar', 2000],
        'daun pandan' => ['ikat', 5, 'lembar', 2000],
        'daun pisang' => ['ikat', 10, 'lembar', 5000],
        'serai' => ['ikat', 5, 'batang', 3000],
        'daun bawang' => ['ikat', 5, 'batang', 3000],
        'jahe' => ['bungkus', 5, 'ruas', 3000],
        'kunyit' => ['bungkus', 5, 'ruas', 2000],
        'lengkuas' => ['bungkus', 3, 'ruas', 2000],
    ];

    // Dijual curah: [kelipatan gram, harga per kg, konversi khusus]
    private const LOOSE = [
        'beras' => [1000, 14000],
        'gula pasir' => [250, 18000, ['sdm' => 12, 'sdt' => 4]],
        'gula merah' => [250, 20000, ['sdm' => 15, 'sdt' => 5]],
        'bawang merah' => [100, 40000, ['siung' => 5]],
        'bawang putih' => [100, 35000, ['siung' => 4]],
        'cabai rawit' => [50, 60000, ['buah' => 1]],
        'cabai merah' => [100, 50000, ['buah' => 10]],
        'kol' => [250, 10000],
        'ayam kampung' => [500, 70000],
        'dada ayam' => [250, 44000],
        'daging sapi' => [250, 130000],
        'iga sapi' => [250, 120000],
        'cumi' => [250, 80000],
        'udang' => [250, 100000],
    ];

    private const SPOONS = ['sdm', 'sdt', 'sendok makan', 'sendok teh', 'tbsp', 'tsp'];

    public function __construct(private UnitConverter $converter) {}

    /** @return array{dimension: string, quantity: float, base_unit: string} */
    public function toBase(string $name, float $quantity, ?string $unit): array
    {
        $item = $this->converter->normalizeName($name);
        $unit = $this->converter->normalizeUnit($unit);

        if ($pack = self::PACKS[$item] ?? null) {
            [$buyUnit, $size, $baseUnit] = $pack;
            $special = $pack[4] ?? [];

            if ($unit === $buyUnit) {
                return $this->base($quantity * $size, $baseUnit);
            }
            if (isset($special[$unit])) {
                return $this->base($quantity * $special[$unit], $baseUnit);
            }
        }

        if ($loose = self::LOOSE[$item] ?? null) {
            $special = $loose[2] ?? [];

            if (isset($special[$unit])) {
                return $this->base($quantity * $special[$unit], 'g');
            }
        }

        $converted = $this->converter->toBase($quantity, $unit);

        return [
            'dimension' => $converted['dimension'],
            'quantity' => $converted['quantity'],
            'base_unit' => $converted['base_unit'],
        ];
    }

    /** @return array{quantity: float, unit: string, price: int} */
    public function purchase(string $name, float $needed, string $baseUnit, float $unitPrice, bool $spoonOnly = false, ?string $recipeUnit = null): array
    {
        $item = $this->converter->normalizeName($name);
        $needed = round($needed, 4);

        if ($pack = self::PACKS[$item] ?? null) {
            [$buyUnit, $size, , $price] = $pack;
            $packs = (int) max(1, ceil($needed / $size));

            return ['quantity' => $packs, 'unit' => $buyUnit, 'price' => $packs * $price];
        }

        if ($loose = self::LOOSE[$item] ?? null) {
            [$step, $pricePerKg] = $loose;
            $grams = max($step, ceil($needed / $step) * $step);

            return $this->weighed($grams, $this->roundPrice($grams / 1000 * $pricePerKg));
        }

        // Bahan di luar katalog
        $priceFor = fn (float $baseQuantity) => max(1000, $this->roundPrice($baseQuantity * $unitPrice));

        if ($spoonOnly) {
            $packs = (int) max(1, ceil($needed / 100));

            return ['quantity' => $packs, 'unit' => 'bungkus', 'price' => max(2000, $priceFor($needed))];
        }

        if ($baseUnit === 'g') {
            $step = $needed < 1000 ? 50 : 250;
            $grams = max(50, ceil($needed / $step) * $step);

            return $this->weighed($grams, $priceFor($grams));
        }

        if ($baseUnit === 'ml') {
            $ml = $needed >= 1000 ? ceil($needed / 500) * 500 : max(50, ceil($needed / 50) * 50);

            return $ml >= 1000
                ? ['quantity' => $ml / 1000, 'unit' => 'liter', 'price' => $priceFor($ml)]
                : ['quantity' => $ml, 'unit' => 'ml', 'price' => $priceFor($ml)];
        }

        $count = (int) max(1, ceil($needed - 0.01));

        return [
            'quantity' => $count,
            'unit' => $baseUnit === 'pcs' ? ($recipeUnit ?: 'buah') : $baseUnit,
            'price' => $priceFor($count),
        ];
    }

    public function isSpoon(?string $unit): bool
    {
        return in_array($this->converter->normalizeUnit($unit), self::SPOONS, true);
    }

    /** Contoh hasil: 1,5 kg, 300 gram, 4 sdm, 3 butir. */
    public function describe(float $quantity, string $baseUnit, bool $spoonOnly = false, ?string $recipeUnit = null): string
    {
        return match (true) {
            $spoonOnly && $baseUnit === 'ml' && $recipeUnit === 'sdt' => qty(round($quantity / 5, 1)).' sdt',
            $spoonOnly && $baseUnit === 'ml' => qty(round($quantity / 15, 1)).' sdm',
            $baseUnit === 'g' && $quantity >= 1000 => qty($quantity / 1000).' kg',
            $baseUnit === 'g' => qty(round($quantity)).' gram',
            $baseUnit === 'ml' && $quantity >= 1000 => qty($quantity / 1000).' liter',
            $baseUnit === 'ml' => qty(round($quantity)).' ml',
            $baseUnit === 'pcs' => qty($quantity).' '.($recipeUnit ?: 'buah'),
            default => qty($quantity).' '.$baseUnit,
        };
    }

    private function weighed(float $grams, int $price): array
    {
        return $grams >= 1000
            ? ['quantity' => $grams / 1000, 'unit' => 'kg', 'price' => $price]
            : ['quantity' => $grams, 'unit' => 'gram', 'price' => $price];
    }

    private function base(float $quantity, string $baseUnit): array
    {
        $converted = $this->converter->toBase($quantity, $baseUnit);

        return [
            'dimension' => $converted['dimension'],
            'quantity' => $converted['quantity'],
            'base_unit' => $converted['base_unit'],
        ];
    }

    private function roundPrice(float $price): int
    {
        return (int) (ceil($price / 500) * 500);
    }
}
