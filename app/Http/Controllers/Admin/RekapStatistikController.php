<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PencariKerja;
use App\Models\Aki;
use Carbon\Carbon;

class RekapStatistikController extends Controller
{
    public function index()
    {
        // TOTAL DATA
        $totalPendaftar = PencariKerja::count();
        $totalAki = Aki::count();

        // REKAP BERDASARKAN STATUS
        $rekapStatus = PencariKerja::select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // REKAP JENIS KELAMIN
        $lakiLaki = PencariKerja::where(
            'jeniskelamin',
            'Laki-laki'
        )->count();

        $perempuan = PencariKerja::where(
            'jeniskelamin',
            'Perempuan'
        )->count();

        // GRAFIK PENDAFTARAN 6 BULAN TERAKHIR
        $labelsBulan = [];
        $dataPendaftaran = [];

        $awal = Carbon::now()->startOfMonth()->subMonths(5);

        for ($i = 0; $i < 6; $i++) {
            $bulan = $awal->copy()->addMonths($i);

            $jumlah = PencariKerja::whereYear(
                'created_at',
                $bulan->year
            )->whereMonth(
                'created_at',
                $bulan->month
            )->count();

            $labelsBulan[] = $bulan->format('m/Y');
            $dataPendaftaran[] = $jumlah;
        }

        return view('admin.rekap-statistik.index', compact(
            'totalPendaftar',
            'totalAki',
            'rekapStatus',
            'lakiLaki',
            'perempuan',
            'labelsBulan',
            'dataPendaftaran'
        ));
    }
}
