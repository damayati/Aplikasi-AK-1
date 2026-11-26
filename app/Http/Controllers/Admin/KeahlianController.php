<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keahlian;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KeahlianController extends Controller
{
    public function index()
    {
        $keahlian = Keahlian::orderBy('nama')->paginate(10);

        return view('admin.keahlian.index', compact('keahlian'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:keahlian,nama',
        ], [
            'nama.required' => 'Nama keahlian wajib diisi.',
            'nama.unique' => 'Nama keahlian sudah tersedia.',
        ]);

        Keahlian::create([
            'nama' => $request->nama,
            'status' => true,
        ]);

        return redirect()
            ->route('admin.keahlian.index')
            ->with('success', 'Data keahlian berhasil ditambahkan.');
    }

    public function update(Request $request, Keahlian $keahlian)
    {
        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('keahlian', 'nama')->ignore($keahlian->id),
            ],
            'status' => 'required|boolean',
        ], [
            'nama.required' => 'Nama keahlian wajib diisi.',
            'nama.unique' => 'Nama keahlian sudah tersedia.',
        ]);

        $keahlian->update([
            'nama' => $request->nama,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.keahlian.index')
            ->with('success', 'Data keahlian berhasil diperbarui.');
    }

    public function destroy(Keahlian $keahlian)
    {
        if ($keahlian->keahlianPencariKerja()->exists()) {
            return back()->with(
                'error',
                'Data keahlian tidak dapat dihapus karena sudah digunakan oleh pendaftar.'
            );
        }

        $keahlian->delete();

        return redirect()
            ->route('admin.keahlian.index')
            ->with('success', 'Data keahlian berhasil dihapus.');
    }
}
