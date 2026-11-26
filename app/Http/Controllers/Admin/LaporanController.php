<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PencariKerja;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status' => ['nullable', 'string'],
            'jeniskelamin' => ['nullable', 'string'],
        ]);

        $query = PencariKerja::with([
            'pendidikan.pendidikan',
            'pendidikan.jurusan',
            'keahlian.keahlian',
        ]);

        // Filter tanggal pendaftaran
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_selesai
            );
        }

        // Filter status pendaftaran
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter jenis kelamin
        if ($request->filled('jeniskelamin')) {
            $query->where(
                'jeniskelamin',
                $request->jeniskelamin
            );
        }

        $totalPendaftar = (clone $query)->count();

        $pendaftar = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.laporan.index',
            compact(
                'pendaftar',
                'totalPendaftar'
            )
        );
    }
}
