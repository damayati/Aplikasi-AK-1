<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agama;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgamaController extends Controller
{
    public function index()
    {
        $agama = Agama::orderBy('nama')->paginate(10);

        return view('admin.agama.index', compact('agama'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:agama,nama',
        ], [
            'nama.required' => 'Nama agama wajib diisi.',
            'nama.unique' => 'Nama agama sudah tersedia.',
        ]);

        Agama::create([
            'nama' => $request->nama,
            'status' => true,
        ]);

        return redirect()->route('admin.agama.index')
            ->with('success', 'Data agama berhasil ditambahkan.');
    }

    public function update(Request $request, Agama $agama)
    {
        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('agama', 'nama')->ignore($agama->id),
            ],
            'status' => 'required|boolean',
        ], [
            'nama.required' => 'Nama agama wajib diisi.',
            'nama.unique' => 'Nama agama sudah tersedia.',
        ]);

        $agama->update([
            'nama' => $request->nama,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.agama.index')
            ->with('success', 'Data agama berhasil diperbarui.');
    }

    public function destroy(Agama $agama)
    {
        $agama->delete();

        return redirect()->route('admin.agama.index')
            ->with('success', 'Data agama berhasil dihapus.');
    }
}
