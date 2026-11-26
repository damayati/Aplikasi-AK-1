<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan semua pengguna.
     */
    public function index()
    {
        $pengguna = User::orderBy('name')->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }


    /**
     * Menampilkan form tambah pengguna.
     */
    public function create()
    {
        return view('admin.pengguna.create');
    }


    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                'in:admin,petugas',
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        User::create([
            'name' => $data['name'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }


    /**
     * Menampilkan detail pengguna.
     */
    public function show(User $pengguna)
    {
        return view('admin.pengguna.show', compact('pengguna'));
    }


    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $pengguna)
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }


    /**
     * Memperbarui pengguna.
     */
    public function update(Request $request, User $pengguna)
    {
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

            'role' => [
                'required',
                'in:admin,petugas',
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        $pengguna->name = $data['name'];
        $pengguna->role = $data['role'];

        if (!empty($data['password'])) {
            $pengguna->password = Hash::make($data['password']);
        }

        $pengguna->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }


    /**
     * Menghapus pengguna.
     */
    public function destroy(User $pengguna)
    {
        if (auth()->id() === $pengguna->id) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun yang sedang digunakan.'
            );
        }

        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}