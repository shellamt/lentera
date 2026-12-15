<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Upt\PengaduanController as UptPengaduanController;

class PengaduanController extends UptPengaduanController
{
    // Mewarisi langsung index() dan show() milik Admin UPT agar data,
    // filter, dan tampilan 100% sama (akses hanya GET read-only sesuai routes/web.php).
}
