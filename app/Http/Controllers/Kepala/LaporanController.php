<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Upt\LaporanController as UptLaporanController;
use App\Models\LaporanPengerjaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends UptLaporanController
{
    public function pekerjaan(Request $request)
    {
        return redirect()->route('kepala.laporan.harian');
    }

    public function harian(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        $formatDokumen = in_array($request->get('format_dokumen'), ['manual', 'srikandi'])
            ? $request->get('format_dokumen')
            : 'manual';

        $laporans = LaporanPengerjaan::with([
                'teknisi.user',
                'barangs',
                'pengaduan',
                'suratTugas',
            ])
            ->whereDate('tanggal_kerja', $tanggal)
            ->latest()
            ->get();

        if ($request->boolean('print')) {
            return Pdf::loadView('upt.laporan.cetak.harian', compact('laporans', 'tanggal', 'formatDokumen'))
                ->setPaper('a4', 'landscape')
                ->stream('laporan-harian-pju-' . $tanggal . ($formatDokumen === 'srikandi' ? '-srikandi' : '') . '.pdf');
        }

        return view('upt.laporan.harian', compact('laporans', 'tanggal'));
    }
}
