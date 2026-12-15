<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Upt\PemetaanController as UptPemetaanController;

class PemetaanController extends UptPemetaanController
{
    // Seluruh endpoint pemetaan GIS (index, getDataAjax, searchAjax, showAjax) sudah bersifat read-only
    // dan dirender dengan URL dinamis berdasarkan prefix route role aktif.
}
