<?php

namespace App\Http\Controllers\Upt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public static function getDaftarGolongan(): array
    {
        return [
            'Golongan IV (Pembina)' => [
                'Pembina (IV/a)' => 'Pembina (IV/a)',
                'Pembina Tingkat I (IV/b)' => 'Pembina Tingkat I (IV/b)',
                'Pembina Utama Muda (IV/c)' => 'Pembina Utama Muda (IV/c)',
                'Pembina Utama Madya (IV/d)' => 'Pembina Utama Madya (IV/d)',
                'Pembina Utama (IV/e)' => 'Pembina Utama (IV/e)',
            ],
            'Golongan III (Penata)' => [
                'Penata Muda (III/a)' => 'Penata Muda (III/a)',
                'Penata Muda Tingkat I (III/b)' => 'Penata Muda Tingkat I (III/b)',
                'Penata (III/c)' => 'Penata (III/c)',
                'Penata Tingkat I (III/d)' => 'Penata Tingkat I (III/d)',
            ],
            'Golongan II (Pengatur)' => [
                'Pengatur Muda (II/a)' => 'Pengatur Muda (II/a)',
                'Pengatur Muda Tingkat I (II/b)' => 'Pengatur Muda Tingkat I (II/b)',
                'Pengatur (II/c)' => 'Pengatur (II/c)',
                'Pengatur Tingkat I (II/d)' => 'Pengatur Tingkat I (II/d)',
            ],
            'Golongan I (Juru)' => [
                'Juru Muda (I/a)' => 'Juru Muda (I/a)',
                'Juru Muda Tingkat I (I/b)' => 'Juru Muda Tingkat I (I/b)',
                'Juru (I/c)' => 'Juru (I/c)',
                'Juru Tingkat I (I/d)' => 'Juru Tingkat I (I/d)',
            ],
            'PPPK & Non-PNS' => [
                'PPPK' => 'PPPK',
                'Tenaga Teknis Lapangan' => 'Tenaga Teknis Lapangan',
                'Tenaga Kontrak / Honorer' => 'Tenaga Kontrak / Honorer',
            ],
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $daftarGolongan = self::getDaftarGolongan();
        return view('upt.profil.index', compact('user', 'daftarGolongan'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email' => 'nullable|email|max:150',
            'nip' => 'nullable|string|max:50',
            'pangkat_golongan' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'jabatan' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'foto_cropped' => 'nullable|string',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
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
        $user->nip = $validated['nip'] ?? null;
        $user->pangkat_golongan = $validated['pangkat_golongan'] ?? null;
        $user->no_hp = $validated['no_hp'] ?? null;
        $user->jabatan = $validated['jabatan'] ?? null;
        $user->save();

        return redirect()->route('upt.profil.index')->with('success', 'Data profil dan foto pengguna berhasil diperbarui dengan rapih dan presisi.');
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
            return redirect()->route('upt.profil.index', ['tab' => 'password'])
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'])
                ->withInput();
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect()->route('upt.profil.index', ['tab' => 'password'])
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
    }
}
