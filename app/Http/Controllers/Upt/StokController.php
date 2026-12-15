<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\MutasiBarang;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function mutasiIndex(Request $request)
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        $stokPerBarang = MutasiBarang::select('barang_id',
                DB::raw("SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) - SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as stok_saat_ini")
            )
            ->groupBy('barang_id')
            ->pluck('stok_saat_ini', 'barang_id');
        $total    = $barangs->count();
        $tersedia = 0;
        $menipis  = 0;
        $habis    = 0;
        $barangHabisCollection = collect();

        foreach ($barangs as $b) {
            $stok = (float) ($stokPerBarang[$b->id] ?? 0);
            if ($stok <= 0) {
                $habis++;
                $barangHabisCollection->push($b);
            } else {
                $tersedia++;
            }
        }

        $ringkasan = [
            'total'    => $total,
            'tersedia' => $tersedia,
            'menipis'  => $menipis,
            'habis'    => $habis,
        ];

        $barangHabis = $barangHabisCollection;


        $queryMasuk = MutasiBarang::with('barang')->where('jenis', 'masuk');
        if ($request->filled('barang_id_masuk')) {
            $queryMasuk->where('barang_id', $request->barang_id_masuk);
        }
        if ($request->filled('bulan_masuk')) {
            $queryMasuk->whereMonth('tanggal', $request->bulan_masuk);
        }
        if ($request->filled('tahun_masuk')) {
            $queryMasuk->whereYear('tanggal', $request->tahun_masuk);
        }
        $masukList = $queryMasuk->orderByDesc('tanggal')->orderByDesc('id')->paginate(15, ['*'], 'pg_masuk')->withQueryString();

        $queryKeluar = MutasiBarang::with([
            'barang',
            'laporanPengerjaan.teknisi.user',
            'laporanPengerjaan.suratTugas',
        ])->where('jenis', 'keluar');
        if ($request->filled('barang_id_keluar')) {
            $queryKeluar->where('barang_id', $request->barang_id_keluar);
        }
        if ($request->filled('bulan_keluar')) {
            $queryKeluar->whereMonth('tanggal', $request->bulan_keluar);
        }
        if ($request->filled('tahun_keluar')) {
            $queryKeluar->whereYear('tanggal', $request->tahun_keluar);
        }
        $keluarList = $queryKeluar->orderByDesc('tanggal')->orderByDesc('id')->paginate(15, ['*'], 'pg_keluar')->withQueryString();

        $activeTab = $request->get('tab', 'masuk');

        return view('upt.barang.mutasi', compact(
            'masukList', 'keluarList', 'barangs', 'activeTab',
            'ringkasan', 'barangHabis'
        ));
    }

    public function mutasiStoreMasuk(Request $request)
    {
        $validated = $request->validate([
            'barang_id'     => 'required|exists:barangs,id',
            'jumlah'        => 'required|numeric|min:0.01',
            'tanggal'       => 'required|date',
            'sumber'        => 'required|string|in:APBD,POKIR,apbd,pokir,pengadaan,manual',
            'supplier'      => 'nullable|string|max:255',
            'no_nota_dinas' => 'nullable|string|max:100',
            'keterangan'    => 'nullable|string'
        ]);

        $validated['jenis'] = 'masuk';
        $barang = Barang::findOrFail($validated['barang_id']);
        if (empty($validated['supplier'])) {
            $validated['supplier'] = $barang->supplier;
        }
        if (empty($validated['sumber'])) {
            $validated['sumber'] = $barang->sumber ?? 'APBD';
        } else {
            $validated['sumber'] = strtoupper($validated['sumber']);
        }

        MutasiBarang::create($validated);

        return back()->with('success', 'Barang masuk ke Gudang UPT berhasil dicatat.');
    }

    public function mutasiUpdateMasuk(Request $request, $id)
    {
        $mutasi = MutasiBarang::where('jenis', 'masuk')->findOrFail($id);

        $validated = $request->validate([
            'barang_id'     => 'required|exists:barangs,id',
            'jumlah'        => 'required|numeric|min:0.01',
            'tanggal'       => 'required|date',
            'sumber'        => 'required|string|in:APBD,POKIR,apbd,pokir,pengadaan,manual',
            'supplier'      => 'nullable|string|max:255',
            'no_nota_dinas' => 'nullable|string|max:100',
            'keterangan'    => 'nullable|string'
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);
        if (empty($validated['supplier'])) {
            $validated['supplier'] = $barang->supplier;
        }
        if (empty($validated['sumber'])) {
            $validated['sumber'] = $barang->sumber ?? 'APBD';
        } else {
            $validated['sumber'] = strtoupper($validated['sumber']);
        }

        if ((int)$mutasi->barang_id === (int)$validated['barang_id']) {
            $selisih = (float)$validated['jumlah'] - (float)$mutasi->jumlah;
            if ($mutasi->barang && ($mutasi->barang->stok_saat_ini + $selisih) < 0) {
                return back()->with('error', 'Jumlah tidak dapat diubah karena stok barang sudah terpakai melebihi sisa yang ada.');
            }
        } else {
            if ($mutasi->barang && ($mutasi->barang->stok_saat_ini - (float)$mutasi->jumlah) < 0) {
                return back()->with('error', 'Barang tidak dapat dipindahkan karena stok barang lama sudah terpakai.');
            }
        }

        $mutasi->update($validated);

        return back()->with('success', 'Riwayat barang masuk ke Gudang UPT berhasil diperbarui.');
    }

    public function mutasiDestroy($id)
    {
        $mutasi = MutasiBarang::where('jenis', 'masuk')->findOrFail($id);

        if ($mutasi->barang && ($mutasi->barang->stok_saat_ini - (float)$mutasi->jumlah) < 0) {
            return back()->with('error', 'Tidak dapat menghapus riwayat ini karena stok barang sudah terpakai melebihi sisa yang ada.');
        }

        $mutasi->delete();

        return back()->with('success', 'Riwayat barang masuk berhasil dihapus.');
    }
}
