<?php

if (! function_exists('rupiah')) {
    /** Format angka menjadi Rupiah, contoh: Rp25.000 */
    function rupiah(int|float|null $amount): string
    {
        return 'Rp'.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('rupiah_short')) {
    /** Format ringkas untuk angka besar, contoh: Rp25,9 jt */
    function rupiah_short(int|float|null $amount): string
    {
        $amount = (float) $amount;

        return $amount >= 1_000_000
            ? 'Rp'.rtrim(rtrim(number_format($amount / 1_000_000, 1, ',', '.'), '0'), ',').' jt'
            : rupiah($amount);
    }
}

if (! function_exists('qty')) {
    /** Tampilkan jumlah tanpa nol desimal yang tidak perlu, contoh: 2 atau 1,5 */
    function qty(int|float|null $value): string
    {
        if ($value === null) {
            return '';
        }

        return rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',');
    }
}
