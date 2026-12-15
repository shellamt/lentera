<?php

namespace App\Observers;

use App\Models\BarangKeluar;

class BarangKeluarObserver
{
    public function created(BarangKeluar $barangKeluar): void
    {
        // Stok kini dihitung secara dinamis dari tabel mutasi_barangs
    }
}
