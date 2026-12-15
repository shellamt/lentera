<?php

namespace App\Observers;

use App\Models\MutasiBarang;

class MutasiBarangObserver
{
    /**
     * Handle the MutasiBarang "created" event.
     * Stok kini dihitung secara dinamis dari agregat tabel mutasi_barangs,
     * sehingga tidak perlu memperbarui kolom stok_saat_ini.
     */
    public function created(MutasiBarang $mutasiBarang): void
    {
        // Stok dihitung langsung dari sum mutasi (lihat Barang::getStokSaatIniAttribute)
    }

    public function updated(MutasiBarang $mutasiBarang): void
    {
        //
    }

    public function deleted(MutasiBarang $mutasiBarang): void
    {
        //
    }

    public function restored(MutasiBarang $mutasiBarang): void
    {
        //
    }

    public function forceDeleted(MutasiBarang $mutasiBarang): void
    {
        //
    }
}
