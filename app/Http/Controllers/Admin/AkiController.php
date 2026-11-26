<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PencariKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AkiController extends Controller
{
    public function terbitkan(Request $request, PencariKerja $pencariKerja)
    {
        if ($pencariKerja->status !== 'MENUNGGU PENERBITAN') {
            return back()->with('error', 'Pendaftar belum memenuhi status untuk penerbitan AK/I.');
        }

        DB::transaction(function () use ($pencariKerja) {
            $pencariKerja->aki()->firstOrCreate(
                [],
                [
                    'tanggalterbit' => now()->toDateString(),
                ]
            );

            $pencariKerja->update([
                'status' => 'AK/I TERBIT',
            ]);
        });

        return redirect()
            ->route('admin.pendaftar.show', $pencariKerja->id)
            ->with('success', 'AK/I berhasil diterbitkan.');
    }
}
