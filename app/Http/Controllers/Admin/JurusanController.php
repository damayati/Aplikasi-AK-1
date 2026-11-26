<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::orderBy('nama')->paginate(10);

        return view('admin.jurusan.index', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:jurusan,nama',
        ], [
            'nama.required' => 'Nama jurusan wajib diisi.',
            'nama.unique' => 'Nama jurusan sudah tersedia.',
        ]);

        Jurusan::create([
            'nama' => $request->nama,
            'status' => true,
        ]);

        return redirect()
            ->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jurusan', 'nama')->ignore($jurusan->id),
            ],
            'status' => 'required|boolean',
        ], [
            'nama.required' => 'Nama jurusan wajib diisi.',
            'nama.unique' => 'Nama jurusan sudah tersedia.',
        ]);

        $jurusan->update([
            'nama' => $request->nama,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan)
    {
        if ($jurusan->pendidikanPencariKerja()->exists()) {
            return back()->with(
                'error',
                'Data jurusan tidak dapat dihapus karena sudah digunakan oleh pendaftar.'
            );
        }

        $jurusan->delete();

        return redirect()
            ->route('admin.jurusan.index')
            ->with('success', 'Data jurusan berhasil dihapus.');
    }
}
