<?php

namespace App\Services;

use Illuminate\Support\Str;

class UnitConverter
{
    private const UNITS = [
        // WEIGHT
        'kg' => ['dimension' => 'weight', 'factor' => 1000, 'base' => 'g'],
        'kilogram' => ['dimension' => 'weight', 'factor' => 1000, 'base' => 'g'],
        'kilograms' => ['dimension' => 'weight', 'factor' => 1000, 'base' => 'g'],

        'g' => ['dimension' => 'weight', 'factor' => 1, 'base' => 'g'],
        'gr' => ['dimension' => 'weight', 'factor' => 1, 'base' => 'g'],
        'gram' => ['dimension' => 'weight', 'factor' => 1, 'base' => 'g'],
        'grams' => ['dimension' => 'weight', 'factor' => 1, 'base' => 'g'],

        'mg' => ['dimension' => 'weight', 'factor' => 0.001, 'base' => 'g'],
        'milligram' => ['dimension' => 'weight', 'factor' => 0.001, 'base' => 'g'],

        'ons' => ['dimension' => 'weight', 'factor' => 100, 'base' => 'g'],
        'hg' => ['dimension' => 'weight', 'factor' => 100, 'base' => 'g'],

        // VOLUME
        'l' => ['dimension' => 'volume', 'factor' => 1000, 'base' => 'ml'],
        'liter' => ['dimension' => 'volume', 'factor' => 1000, 'base' => 'ml'],
        'litre' => ['dimension' => 'volume', 'factor' => 1000, 'base' => 'ml'],

        'ml' => ['dimension' => 'volume', 'factor' => 1, 'base' => 'ml'],
        'milliliter' => ['dimension' => 'volume', 'factor' => 1, 'base' => 'ml'],
        'mililiter' => ['dimension' => 'volume', 'factor' => 1, 'base' => 'ml'],
        'cc' => ['dimension' => 'volume', 'factor' => 1, 'base' => 'ml'],

        // SPOON
        'sdm' => ['dimension' => 'volume', 'factor' => 15, 'base' => 'ml'],
        'sendok makan' => ['dimension' => 'volume', 'factor' => 15, 'base' => 'ml'],
        'tbsp' => ['dimension' => 'volume', 'factor' => 15, 'base' => 'ml'],

        'sdt' => ['dimension' => 'volume', 'factor' => 5, 'base' => 'ml'],
        'sendok teh' => ['dimension' => 'volume', 'factor' => 5, 'base' => 'ml'],
        'tsp' => ['dimension' => 'volume', 'factor' => 5, 'base' => 'ml'],

        // COUNT
        'pcs' => ['dimension' => 'count', 'factor' => 1, 'base' => 'pcs'],
        'pc' => ['dimension' => 'count', 'factor' => 1, 'base' => 'pcs'],
        'buah' => ['dimension' => 'count', 'factor' => 1, 'base' => 'pcs'],
        'butir' => ['dimension' => 'count', 'factor' => 1, 'base' => 'pcs'],
        'biji' => ['dimension' => 'count', 'factor' => 1, 'base' => 'pcs'],

        'lusin' => ['dimension' => 'count', 'factor' => 12, 'base' => 'pcs'],
        'dozen' => ['dimension' => 'count', 'factor' => 12, 'base' => 'pcs'],
    ];

    /**
     * Normalisasi satuan agar penulisan berbeda
     * dapat dikenali sebagai satuan yang sama.
     */
    public function normalizeUnit(?string $unit): string
    {
        return Str::lower(trim(preg_replace('/\s+/', ' ', (string) $unit)));
    }

    /**
     * Normalisasi nama bahan.
     *
     * Sengaja tidak menggunakan fuzzy matching
     * agar bahan berbeda tidak tergabung otomatis.
     */
    public function normalizeName(string $name): string
    {
        return Str::lower(
            trim(preg_replace('/\s+/', ' ', $name))
        );
    }

    /**
     * Mengubah jumlah ke satuan dasar.
     */
    public function toBase(float $quantity, ?string $unit): array
    {
        $normalized = $this->normalizeUnit($unit);

        $definition = self::UNITS[$normalized] ?? null;

        if ($definition) {
            return [
                'dimension' => $definition['dimension'],
                'quantity' => $quantity * $definition['factor'],
                'base_unit' => $definition['base'],
                'factor' => $definition['factor'],
                'display_unit' => $normalized,
            ];
        }

        // Satuan yang tidak dikenal hanya cocok dengan
        // satuan yang penulisannya sama.
        return [
            'dimension' => 'custom:' . $normalized,
            'quantity' => $quantity,
            'base_unit' => $normalized,
            'factor' => 1,
            'display_unit' => $normalized,
        ];
    }

    /**
     * Mengubah jumlah dari satuan dasar
     * ke satuan yang ingin ditampilkan.
     */
    public function fromBase(float $quantity, ?string $unit): float
    {
        $base = $this->toBase(1, $unit);

        return $quantity / $base['factor'];
    }

    /**
     * Kunci pencocokan nama bahan dan dimensi satuan.
     */
    public function matchingKey(string $name, ?string $unit): string
    {
        $normalized = $this->toBase(1, $unit);

        return $this->normalizeName($name)
            . '|'
            . $normalized['dimension'];
    }

    /**
     * Mengecek apakah dua satuan dapat dibandingkan.
     */
    public function isCompatible(?string $unitA, ?string $unitB): bool
    {
        $a = $this->toBase(1, $unitA);
        $b = $this->toBase(1, $unitB);

        return $a['dimension'] === $b['dimension'];
    }
}