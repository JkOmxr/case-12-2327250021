<?php

/*
|--------------------------------------------------------------------------
| Helper global aplikasi
|--------------------------------------------------------------------------
| File ini didaftarkan di composer.json (autoload > files) sehingga
| fungsi di bawah bisa dipanggil dari mana saja, termasuk Blade.
*/

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi mata uang Rupiah. Contoh: 150000 -> "Rp 150.000".
     */
    function rupiah(int|float|null $angka): string
    {
        return 'Rp '.number_format((float) $angka, 0, ',', '.');
    }
}
