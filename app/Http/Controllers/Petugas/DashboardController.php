<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\PencariKerja;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftar = PencariKerja::count();

        $menungguVerifikasi = PencariKerja::where(
            'status',
            'MENUNGGU VERIFIKASI'
        )->count();

        $perluPerbaikan = PencariKerja::where(
            'status',
            'PERLU PERBAIKAN'
        )->count();

        $akiTerbit = PencariKerja::where(
            'status',
            'AK/I TERBIT'
        )->count();

        $ditolak = PencariKerja::where(
            'status',
            'DITOLAK'
        )->count();

        $pendaftarTerbaru = PencariKerja::latest()
            ->take(10)
            ->get();

        return view('petugas.dashboard', compact(
            'totalPendaftar',
            'menungguVerifikasi',
            'perluPerbaikan',
            'akiTerbit',
            'ditolak',
            'pendaftarTerbaru'
        ));
    }
}