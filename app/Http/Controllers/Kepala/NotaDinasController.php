<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Controller;
use App\Models\MutasiBarang;
use App\Models\Pengadaan;
use App\Services\NotaDinasDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotaDinasController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengadaan::with(['items.barang', 'dibuatOleh', 'disetujuiOleh']);

        if ($request->filled('status') && in_array($request->status, ['menunggu', 'disetujui', 'revisi'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhere('kepada', 'like', "%{$search}%")
                  ->orWhere('dari', 'like', "%{$search}%");
            });
        }

        $notaDinasList = $query->orderByRaw("FIELD(status, 'menunggu', 'revisi', 'disetujui')")
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'menunggu'  => Pengadaan::where('status', 'menunggu')->count(),
            'revisi'    => Pengadaan::where('status', 'revisi')->count(),
            'disetujui' => Pengadaan::where('status', 'disetujui')->count(),
            'semua'     => Pengadaan::count(),
        ];

        return view('kepala.nota_dinas.index', compact('notaDinasList', 'counts'));
    }

    public function show($id)
    {
        $pengadaan = Pengadaan::with(['dibuatOleh', 'disetujuiOleh'])->findOrFail($id);
        $itemsPaginated = $pengadaan->items()
            ->with('barang')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $barangIds = $itemsPaginated->pluck('barang_id')->filter()->unique()->toArray();
        $stokPerBarang = [];
        if (!empty($barangIds)) {
            $stokPerBarang = MutasiBarang::whereIn('barang_id', $barangIds)
                ->select(
                    'barang_id',
                    DB::raw("SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE -jumlah END) as stok")
                )
                ->groupBy('barang_id')
                ->pluck('stok', 'barang_id')
                ->toArray();
        }

        return view('kepala.nota_dinas.show', compact('pengadaan', 'itemsPaginated', 'stokPerBarang'));
    }

    public function approve(Request $request, $id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        $validated = $request->validate([
            'catatan_kepala_upt' => 'nullable|string|max:1000',
        ]);

        $pengadaan->update([
            'status'             => 'disetujui',
            'catatan_kepala_upt' => $validated['catatan_kepala_upt'] ?: null,
            'disetujui_oleh'     => Auth::id(),
            'disetujui_pada'     => now(),
        ]);

        return redirect()
            ->route('kepala.nota-dinas.show', $pengadaan->id)
            ->with('success', "Nota Dinas {$pengadaan->nomor_surat} berhasil disetujui (ACC).");
    }

    public function revise(Request $request, $id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        $validated = $request->validate([
            'catatan_kepala_upt' => 'required|string|max:1000',
        ], [
            'catatan_kepala_upt.required' => 'Catatan revisi wajib diisi agar Admin UPT mengetahui bagian yang perlu diperbaiki.',
        ]);

        $pengadaan->update([
            'status'             => 'revisi',
            'catatan_kepala_upt' => $validated['catatan_kepala_upt'],
            'disetujui_oleh'     => Auth::id(),
            'disetujui_pada'     => now(),
        ]);

        return redirect()
            ->route('kepala.nota-dinas.show', $pengadaan->id)
            ->with('success', "Nota Dinas {$pengadaan->nomor_surat} dikembalikan kepada Admin UPT untuk direvisi.");
    }

    public function cetak(Request $request, $id, NotaDinasDocumentService $docService)
    {
        $pengadaan = Pengadaan::with(['items.barang', 'dibuatOleh', 'disetujuiOleh'])->findOrFail($id);
        $overrideFormat = $request->get('format');
        [$meta, $items] = $docService->buildFromPengadaan($pengadaan, $overrideFormat);

        if ($items === []) {
            return back()->with('error', 'Item barang pada Nota Dinas ini kosong.');
        }

        $action = $request->get('action', 'preview');
        if ($action === 'word') {
            return $docService->renderWord($meta, $items);
        }
        if ($action === 'pdf') {
            return $docService->renderPdf($meta, $items, 'stream');
        }

        return $docService->renderPreview($meta, $items);
    }
}
