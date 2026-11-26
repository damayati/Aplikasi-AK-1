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
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'name.max' => 'Nama admin maksimal 255 karakter.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'foto.image' => 'File yang dipilih harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $admin->name = $data['name'];

        if (!empty($data['password'])) {
            $admin->password = Hash::make($data['password']);
        }

        if ($request->hasFile('foto')) {

            if (!empty($admin->foto)) {
                Storage::disk('public')->delete($admin->foto);
            }

            $admin->foto = $request->file('foto')->store(
                'profil',
                'public'
            );
        }

        $admin->save();

        return back()->with(
            'success',
            'Profil admin berhasil diperbarui.'
        );
    }
}