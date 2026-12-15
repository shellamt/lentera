<?php

namespace App\Observers;

use App\Models\BarangMasuk;

class BarangMasukObserver
{
    public function created(BarangMasuk $barangMasuk): void
    {
        // Stok kini dihitung secara dinamis dari tabel mutasi_barangs
    }
}
