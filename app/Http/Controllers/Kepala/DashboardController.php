<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Upt\DashboardController as UptDashboardController;

class DashboardController extends UptDashboardController
{
    // Menggunakan tampilan dan metrik Dashboard yang sama persis dengan Admin UPT,
    // dengan tautan dan akses yang disesuaikan otomatis ke role Kepala UPT (read-only).
}
