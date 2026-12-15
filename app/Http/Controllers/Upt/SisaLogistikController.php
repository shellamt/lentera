<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\MutasiBarang;
use Illuminate\Support\Facades\DB;

class SisaLogistikController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $periode = $request->input('periode', date('m'));

        $isQuarter = in_array($periode, ['Q1', 'Q2', 'Q3', 'Q4']);
        if ($isQuarter) {
            $quarterMap = [
                'Q1' => [1, 2, 3],
                'Q2' => [4, 5, 6],
                'Q3' => [7, 8, 9],
                'Q4' => [10, 11, 12],
            ];
            $months = $quarterMap[$periode];
            $startMonth = $months[0];
        } else {
            $startMonth = (int)$periode;
            $months = [$startMonth];
        }

        $query = Barang::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nama_barang', 'like', "%{$s}%")
                  ->orWhere('kode_barang', 'like', "%{$s}%");
            });
        }

        // Urutkan barang secara descending
        $barangs = $query->orderByDesc('id')->paginate(15)->withQueryString();

        foreach ($barangs as $barang) {
            // Stok sebelum periode ini (sebelum $startMonth)
            $stokAwal = MutasiBarang::where('barang_id', $barang->id)
                ->where(function ($q) use ($tahun, $startMonth) {
                    $q->whereYear('tanggal', '<', $tahun)
                      ->orWhere(function ($q2) use ($tahun, $startMonth) {
                          $q2->whereYear('tanggal', '=', $tahun)
                             ->whereMonth('tanggal', '<', $startMonth);
                      });
                })
                ->select(DB::raw("SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) - SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as stok_awal"))
                ->value('stok_awal') ?? 0;

            // Mutasi dalam periode ini (satu bulan atau tiga bulan)
            $masuk = MutasiBarang::where('barang_id', $barang->id)
                ->whereYear('tanggal', $tahun)
                ->whereIn(DB::raw('MONTH(tanggal)'), $months)
                ->where('jenis', 'masuk')
                ->sum('jumlah');

            $keluar = MutasiBarang::where('barang_id', $barang->id)
                ->whereYear('tanggal', $tahun)
                ->whereIn(DB::raw('MONTH(tanggal)'), $months)
                ->where('jenis', 'keluar')
                ->sum('jumlah');

            $barang->stok_awal = $stokAwal;
            $barang->masuk = $masuk;
            $barang->keluar = $keluar;
            $barang->sisa = $stokAwal + $masuk - $keluar;
        }

        $namaPeriode = '';
        if ($isQuarter) {
            $namaPeriode = 'Triwulan ' . str_replace('Q', '', $periode) . ' ' . $tahun;
        } else {
            $namaPeriode = \Carbon\Carbon::createFromDate($tahun, $periode, 1)->translatedFormat('F Y');
        }

        return view('upt.barang.sisa_logistik', compact('barangs', 'tahun', 'periode', 'namaPeriode', 'isQuarter'));
    }
}
