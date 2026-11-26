<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aki;
use Illuminate\Http\Request;

class LaporanAkiController extends Controller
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
        ]);

        $query = Aki::with('pencariKerja');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggalterbit',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggalterbit',
                '<=',
                $request->tanggal_selesai
            );
        }

        $totalAki = (clone $query)->count();

        $laporan = $query
            ->latest('tanggalterbit')
            ->paginate(15)
            ->withQueryString();

        return view('admin.laporan-aki.index', compact(
            'laporan',
            'totalAki'
        ));
    }
}
