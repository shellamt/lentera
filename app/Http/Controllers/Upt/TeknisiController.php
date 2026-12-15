<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Teknisi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeknisiController extends Controller
{
    public function index(Request $request)
    {
        $query = Teknisi::with(['user'])
            ->withCount(['suratTugas as tugas_teknisis_count', 'laporanPengerjaans as laporan_pekerjaans_count']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('kontak', 'like', "%{$search}%")
                  ->orWhere('spesialisasi', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }
        if ($request->filled('status')) {
            $query->where('status_aktif', $request->status === 'aktif');
        }
        if ($request->filled('tim')) {
            $query->where('default_tim', $request->tim);
        }

        $teknisis = $query->orderBy('default_tim')->orderBy('nama')->paginate(15)->withQueryString();

        return view('upt.teknisi.index', compact('teknisis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'nip'         => 'nullable|string|max:50',
            'tim'         => 'required|in:putih,merah',
            'kontak'      => 'nullable|string|max:20',
            'spesialisasi'=> 'nullable|string|max:255',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        $timUser = User::where('username', 'tim' . $validated['tim'])->first() ?? User::where('role', 'teknisi')->first();

        Teknisi::create([
            'user_id'     => $timUser?->id,
            'nama'        => $validated['nama'],
            'nip'         => $validated['nip'] ?? '-',
            'kontak'      => $validated['kontak'] ?? null,
            'spesialisasi'=> $validated['spesialisasi'] ?? null,
            'default_tim' => $validated['tim'],
            'status_aktif'=> $validated['status'] === 'aktif',
        ]);

        return back()->with('success', 'Data personel teknisi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'nip'         => 'nullable|string|max:50',
            'tim'         => 'required|in:putih,merah',
            'kontak'      => 'nullable|string|max:20',
            'spesialisasi'=> 'nullable|string|max:255',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        $timUser = User::where('username', 'tim' . $validated['tim'])->first();

        $teknisi->update([
            'user_id'     => $timUser ? $timUser->id : $teknisi->user_id,
            'nama'        => $validated['nama'],
            'nip'         => $validated['nip'] ?? $teknisi->nip,
            'kontak'      => $validated['kontak'] ?? null,
            'spesialisasi'=> $validated['spesialisasi'] ?? null,
            'default_tim' => $validated['tim'],
            'status_aktif'=> $validated['status'] === 'aktif',
        ]);

        return back()->with('success', 'Data personel teknisi berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $teknisi = Teknisi::findOrFail($id);
        $teknisi->update(['status_aktif' => !$teknisi->status_aktif]);

        return back()->with('success', 'Status operasional teknisi berhasil diubah.');
    }

    public function destroy($id)
    {
        $teknisi = Teknisi::findOrFail($id);
        $teknisi->delete();

        return back()->with('success', 'Data personel teknisi berhasil dihapus.');
    }
}
