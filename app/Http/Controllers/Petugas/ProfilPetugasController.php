<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilPetugasController extends Controller
{
    public function index()
    {
        $petugas = Auth::user();

        return view('petugas.profil.index', compact('petugas'));
    }

    public function update(Request $request)
    {
        $petugas = Auth::user();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'name.max' => 'Nama petugas maksimal 255 karakter.',
            'foto.image' => 'File yang dipilih harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $petugas->name = $data['name'];

        if ($request->hasFile('foto')) {

            if (!empty($petugas->foto)) {
                Storage::disk('public')->delete($petugas->foto);
            }

            $petugas->foto = $request->file('foto')->store(
                'profil',
                'public'
            );
        }

        $petugas->save();

        return back()->with(
            'success',
            'Profil petugas berhasil diperbarui.'
        );
    }
}