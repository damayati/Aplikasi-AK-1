<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilAdminController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        return view('admin.profil.index', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',

            'password' => 'nullable|string|min:8|confirmed',

            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // UPDATE NAMA
        $admin->name = $data['name'];

        // UPDATE PASSWORD JIKA DIISI
        if (!empty($data['password'])) {
            $admin->password = Hash::make($data['password']);
        }

        // UPDATE FOTO PROFIL
        if ($request->hasFile('foto')) {

            // Simpan foto baru terlebih dahulu
            $fotoBaru = $request->file('foto')->store(
                'profil',
                'public'
            );

            if (!$fotoBaru) {
                return back()->withErrors([
                    'foto' => 'Foto gagal disimpan.'
                ]);
            }

            // Simpan path foto baru
            $fotoLama = $admin->foto;
            $admin->foto = $fotoBaru;

            $admin->save();

            // Hapus foto lama setelah foto baru berhasil disimpan
            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }

            return redirect()
                ->route('admin.profil.index')
                ->with('success', 'Profil dan foto admin berhasil diperbarui.');
        }

        $admin->save();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }
}
