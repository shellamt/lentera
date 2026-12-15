<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuratTugas;
use App\Models\Teknisi;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    private function getTeknisiIds()
    {
        return Teknisi::where('user_id', Auth::id())->pluck('id')->toArray();
    }

    public function index(Request $request)
    {
        $teknisiIds = $this->getTeknisiIds();

        // Hanya tampilkan surat tugas AKTIF yang belum selesai dilaporkan
        $query = SuratTugas::whereHas('teknisis', function ($q) use ($teknisiIds) {
            $q->whereIn('teknisis.id', $teknisiIds);
        })
        ->whereDoesntHave('laporanPengerjaans')
        ->whereHas('pengaduans', function ($q) {
            $q->where('pengaduans.status', '!=', 'selesai');
        })
        ->with(['pengaduans', 'laporanPengerjaans', 'dibuatOleh']);

        // TERBARU DI ATAS
        $tugasList = $query->latest()->paginate(15)->withQueryString();

        return view('teknisi.tugas.index', compact('tugasList'));
    }

    public function show($id)
    {
        $teknisiIds = $this->getTeknisiIds();

        $suratTugas = SuratTugas::whereHas('teknisis', function ($q) use ($teknisiIds) {
                $q->whereIn('teknisis.id', $teknisiIds);
            })
            ->with([
                'teknisis.user',
                'pengaduans',
                'laporanPengerjaans.teknisi.user',
                'laporanPengerjaans.barangs',
                'dibuatOleh',
            ])
            ->findOrFail($id);

        $barangs = \App\Models\Barang::orderBy('nama_barang')->get();

        return view('teknisi.tugas.show', compact('suratTugas', 'barangs'));
    }

    public function histori(Request $request)
    {
        $teknisiIds = $this->getTeknisiIds();

        $historis = SuratTugas::whereHas('teknisis', function ($q) use ($teknisiIds) {
                $q->whereIn('teknisis.id', $teknisiIds);
            })
            ->with(['pengaduans', 'laporanPengerjaans', 'dibuatOleh'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('teknisi.histori', compact('historis'));
    }
}

