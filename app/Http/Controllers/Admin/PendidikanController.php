<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendidikan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendidikanController extends Controller
{
    public function index()
    {
        $pendidikan = Pendidikan::orderBy('nama')->paginate(10);

        return view('admin.pendidikan.index', compact('pendidikan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:pendidikan,nama',
        ], [
            'nama.required' => 'Nama pendidikan wajib diisi.',
            'nama.unique' => 'Nama pendidikan sudah tersedia.',
        ]);

        Pendidikan::create([
            'nama' => $request->nama,
            'status' => true,
        ]);

        return redirect()
            ->route('admin.pendidikan.index')
            ->with('success', 'Data pendidikan berhasil ditambahkan.');
    }

    public function update(Request $request, Pendidikan $pendidikan)
    {
        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pendidikan', 'nama')->ignore($pendidikan->id),
            ],
            'status' => 'required|boolean',
        ], [
            'nama.required' => 'Nama pendidikan wajib diisi.',
            'nama.unique' => 'Nama pendidikan sudah tersedia.',
        ]);

        $pendidikan->update([
            'nama' => $request->nama,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.pendidikan.index')
            ->with('success', 'Data pendidikan berhasil diperbarui.');
    }

    public function destroy(Pendidikan $pendidikan)
    {
        if ($pendidikan->pendidikanPencariKerja()->exists()) {
            return back()->with(
                'error',
                'Data pendidikan tidak dapat dihapus karena sudah digunakan oleh pendaftar.'
            );
        }

        $pendidikan->delete();

        return redirect()
            ->route('admin.pendidikan.index')
            ->with('success', 'Data pendidikan berhasil dihapus.');
    }
}
