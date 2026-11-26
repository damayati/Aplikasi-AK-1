<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PencariKerja;
use Barryvdh\DomPDF\Facade\Pdf;

class StatusController extends Controller
{
    public function cek(Request $request)
    {
        // Hapus akses pengecekan sebelumnya
        session()->forget('status_aki_pencarikerja_id');

        $request->validate([
            'nomorpendaftaran' => 'required|string',
            'kodeakses' => 'required|string',
        ], [
            'nomorpendaftaran.required' => 'Nomor pendaftaran wajib diisi.',
            'kodeakses.required' => 'Kode akses wajib diisi.',
        ]);

        $pencariKerja = PencariKerja::where(
            'nomorpendaftaran',
            $request->nomorpendaftaran
        )
        ->where('kodeakses', $request->kodeakses)
        ->first();

        if (!$pencariKerja) {
            return back()
                ->withInput($request->only('nomorpendaftaran'))
                ->with('error', 'Nomor pendaftaran atau kode akses tidak sesuai.');
        }

        // Simpan akses pendaftar yang berhasil diverifikasi
        session([
            'status_aki_pencarikerja_id' => $pencariKerja->id,
        ]);

        return view('status.hasil', compact('pencariKerja'));
    }

    public function cetak()
    {
        // Pastikan pengguna sudah berhasil mengecek identitasnya
        $id = session('status_aki_pencarikerja_id');

        if (!$id) {
            return redirect()
                ->route('status')
                ->with('error', 'Silakan cek status pendaftaran terlebih dahulu.');
        }

        $pencariKerja = PencariKerja::with([
            'pendidikan.pendidikan',
            'keahlian.keahlian',
            'dokumen',
            'aki',
            'laporanAki',
        ])->findOrFail($id);

        // Kartu hanya dapat dicetak setelah diterbitkan
        if (
            $pencariKerja->status !== 'AK/I TERBIT' ||
            !$pencariKerja->aki
        ) {
            abort(403, 'Kartu AK/I belum diterbitkan.');
        }

        // Ambil foto pencari kerja
        $foto = $pencariKerja->dokumen
            ->firstWhere('jenisdokumen', 'foto');

        $fotoPath = null;

        if ($foto && Storage::disk('public')->exists($foto->path)) {
            $fotoPath = Storage::disk('public')->path($foto->path);
        }

        // Buat PDF kartu AK/I
        $pdf = Pdf::loadView('status.kartu-pdf', [
            'pencariKerja' => $pencariKerja,
            'fotoPath' => $fotoPath,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream(
            'Kartu-AK-I-' . $pencariKerja->nomorpendaftaran . '.pdf'
        );
    }
}
