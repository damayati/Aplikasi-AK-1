<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('admin')
            ->latest();

        // Pencarian aktivitas, keterangan, dan nama admin
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('aktivitas', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('admin', function ($adminQuery) use ($search) {
                        $adminQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_akhir
            );
        }

        $aktivitas = $query->paginate(15)->withQueryString();

        $totalAktivitas = ActivityLog::count();

        $aktivitasHariIni = ActivityLog::whereDate(
            'created_at',
            today()
        )->count();

        $aktivitasTerbaru = ActivityLog::latest()->first();

        return view('admin.log-aktivitas.index', compact(
            'aktivitas',
            'totalAktivitas',
            'aktivitasHariIni',
            'aktivitasTerbaru'
        ));
    }
}
