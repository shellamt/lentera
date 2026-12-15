<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Upt\ProfilController as UptProfilController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $daftarGolongan = UptProfilController::getDaftarGolongan();
        $teknisi = $user->teknisi;
        return view('teknisi.profil.index', compact('user', 'daftarGolongan', 'teknisi'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email' => 'nullable|email|max:150',
            'no_hp' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:50',
            'pangkat_golongan' => 'nullable|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'foto_cropped' => 'nullable|string',
        ], [
            'name.required' => 'Nama teknisi wajib diisi.',
            'username.required' => 'Username akun wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-) dan garis bawah (_).',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus berupa JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        // Handle hapus foto profil
        if ($request->boolean('hapus_foto')) {
            if (!empty($user->foto) && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = null;
        }

        // Handle upload foto cropped presisi (Base64)
        if (!$request->boolean('hapus_foto') && !empty($request->input('foto_cropped'))) {
            $croppedData = $request->input('foto_cropped');
            if (str_starts_with($croppedData, 'data:image/')) {
                $parts = explode(',', $croppedData, 2);
                if (count($parts) === 2) {
                    $meta = $parts[0];
                    $base64 = $parts[1];
                    if (preg_match('/^data:image\/([a-zA-Z0-9]+);base64$/', $meta, $m)) {
                        $type = strtolower($m[1]);
                        if (in_array($type, ['jpeg', 'jpg', 'png', 'webp'])) {
                            $decoded = base64_decode($base64);
                            if ($decoded !== false && strlen($decoded) > 0) {
                                if (!empty($user->foto) && Storage::disk('public')->exists($user->foto)) {
                                    Storage::disk('public')->delete($user->foto);
                                }
                                $ext = ($type === 'jpeg') ? 'jpg' : $type;
                                $filename = 'avatars/avatar_' . $user->id . '_' . time() . '.' . $ext;
                                Storage::disk('public')->put($filename, $decoded);
                                $user->foto = $filename;
                            }
                        }
                    }
                }
            }
        } elseif (!$request->boolean('hapus_foto') && $request->hasFile('foto')) {
            // Handle upload file foto langsung (tanpa crop)
            if (!empty($user->foto) && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $fotoPath = $request->file('foto')->store('avatars', 'public');
            $user->foto = $fotoPath;
        }

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'] ?? null;
        $user->no_hp = $validated['no_hp'] ?? null;
        $user->nip = $validated['nip'] ?? null;
        $user->pangkat_golongan = $validated['pangkat_golongan'] ?? null;
        $user->jabatan = $validated['jabatan'] ?? null;
        $user->save();

        // Sync with Teknisi model if present
        if ($user->teknisi) {
            $user->teknisi->update([
                'nama' => $user->name,
                'nip' => $user->nip ?: '-',
                'kontak' => $user->no_hp,
            ]);
        }

        return redirect()->route('teknisi.profil.index')->with('success', 'Data profil dan foto teknisi berhasil diperbarui dengan rapih dan presisi.');
    }

    public function edit(Request $request)
    {
        return $this->update($request);
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('teknisi.profil.index', ['tab' => 'password'])
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'])
                ->withInput();
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect()->route('teknisi.profil.index', ['tab' => 'password'])
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
    }
}
