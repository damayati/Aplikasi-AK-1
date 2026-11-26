<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumenPencariKerja;
use App\Models\PencariKerja;
use App\Models\VerifikasiPencariKerja;
use App\Models\PerbaikanPencariKerja;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftarController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SEMUA PENDAFTAR
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pendaftar = PencariKerja::latest()
            ->paginate(10);

        return view(
            'admin.pendaftar.index',
            compact('pendaftar')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MENUNGGU VERIFIKASI
    |--------------------------------------------------------------------------
    */

    public function menunggu()
    {
        $pendaftar = PencariKerja::where(
            'status',
            'MENUNGGU VERIFIKASI'
        )
            ->latest()
            ->paginate(10);

        return view(
            'admin.pendaftar.index',
            compact('pendaftar')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PERLU PERBAIKAN
    |--------------------------------------------------------------------------
    */

    public function perbaikan()
    {
        $pendaftar = PencariKerja::where(
            'status',
            'PERLU PERBAIKAN'
        )
            ->latest()
            ->paginate(10);

        return view(
            'admin.pendaftar.index',
            compact('pendaftar')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MENUNGGU PENERBITAN AK/I
    |--------------------------------------------------------------------------
    */

    public function menungguPenerbitan()
    {
        $pendaftar = PencariKerja::where(
            'status',
            'MENUNGGU PENERBITAN'
        )
            ->latest()
            ->paginate(10);

        return view(
            'admin.pendaftar.index',
            compact('pendaftar')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AK/I TERBIT
    |--------------------------------------------------------------------------
    */

    public function terbit()
    {
        $pendaftar = PencariKerja::where(
            'status',
            'AK/I TERBIT'
        )
            ->latest()
            ->paginate(10);

        return view(
            'admin.pendaftar.index',
            compact('pendaftar')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DITOLAK
    |--------------------------------------------------------------------------
    */

    public function ditolak()
    {
        $pendaftar = PencariKerja::where(
            'status',
            'DITOLAK'
        )
            ->latest()
            ->paginate(10);

        return view(
            'admin.pendaftar.index',
            compact('pendaftar')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENDAFTAR
    |--------------------------------------------------------------------------
    */

    public function show(PencariKerja $pencariKerja)
    {
        $pencariKerja->load([
            'pendidikan',
            'keahlian',
            'dokumen',
            'verifikasi',
            'perbaikan',
            'aki',
            'laporanAki',
        ]);

        return view(
            'admin.pendaftar.show',
            compact('pencariKerja')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LIHAT DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function dokumen(
        PencariKerja $pencariKerja,
        DokumenPencariKerja $dokumen
    ) {
        if (
            (int) $dokumen->pencarikerjaid !==
            (int) $pencariKerja->id
        ) {
            abort(404, 'Dokumen tidak sesuai dengan pendaftar.');
        }

        if (empty($dokumen->path)) {
            abort(404, 'Path dokumen kosong.');
        }

        if (Storage::disk('public')->exists($dokumen->path)) {
            return Storage::disk('public')->response(
                $dokumen->path,
                $dokumen->namafile ?: basename($dokumen->path),
                [
                    'Content-Disposition' => 'inline',
                ]
            );
        }

        if (Storage::disk('local')->exists($dokumen->path)) {
            return Storage::disk('local')->response(
                $dokumen->path,
                $dokumen->namafile ?: basename($dokumen->path),
                [
                    'Content-Disposition' => 'inline',
                ]
            );
        }

        abort(404, 'File dokumen tidak ditemukan.');
    }

    /*
    |--------------------------------------------------------------------------
    | FILE DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function dokumenFile(
        PencariKerja $pencariKerja,
        DokumenPencariKerja $dokumen
    ) {
        if (
            (int) $dokumen->pencarikerjaid !==
            (int) $pencariKerja->id
        ) {
            abort(404, 'Dokumen tidak sesuai dengan pendaftar.');
        }

        if (empty($dokumen->path)) {
            abort(404, 'Path dokumen kosong.');
        }

        if (Storage::disk('public')->exists($dokumen->path)) {
            return Storage::disk('public')->response(
                $dokumen->path,
                $dokumen->namafile
            );
        }

        if (Storage::disk('local')->exists($dokumen->path)) {
            return Storage::disk('local')->response(
                $dokumen->path,
                $dokumen->namafile
            );
        }

        abort(404, 'File tidak ditemukan di penyimpanan.');
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function downloadDokumen(
        PencariKerja $pencariKerja,
        DokumenPencariKerja $dokumen
    ) {
        if (
            (int) $dokumen->pencarikerjaid !==
            (int) $pencariKerja->id
        ) {
            abort(404);
        }

        if (empty($dokumen->path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        // Cari file pada penyimpanan public atau local.
        $disk = null;

        if (Storage::disk('public')->exists($dokumen->path)) {
            $disk = Storage::disk('public');
        } elseif (Storage::disk('local')->exists($dokumen->path)) {
            $disk = Storage::disk('local');
        }

        if (!$disk) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        // Bersihkan output buffer yang sudah berisi data.
        if (ob_get_level() > 0 && ob_get_length() > 0) {
            @ob_clean();
        }

        $lokasiFile = $disk->path($dokumen->path);

        $namaFile = $dokumen->namafile
            ?: basename($dokumen->path);

        $jenisFile = $disk->mimeType($dokumen->path)
            ?: 'application/octet-stream';

        return response()->download(
            $lokasiFile,
            $namaFile,
            [
                'Content-Type' => $jenisFile,
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS SATU PENDAFTAR
    |--------------------------------------------------------------------------
    */

    public function destroy(
        PencariKerja $pencariKerja
    ) {
        $this->hapusDataPendaftar(
            $pencariKerja
        );

        return back()->with(
            'success',
            'Data pendaftar berhasil dihapus.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS BANYAK PENDAFTAR
    |--------------------------------------------------------------------------
    */

    public function deleteSelected(
        Request $request
    ) {
        $data = $request->validate([
            'ids' => [
                'required',
                'array',
                'min:1',
            ],

            'ids.*' => [
                'integer',
                'exists:pencarikerja,id',
            ],
        ]);

        $jumlah = 0;

        foreach ($data['ids'] as $id) {
            $pencariKerja = PencariKerja::find($id);

            if (!$pencariKerja) {
                continue;
            }

            $this->hapusDataPendaftar(
                $pencariKerja
            );

            $jumlah++;
        }

        return back()->with(
            'success',
            $jumlah . ' data pendaftar berhasil dihapus.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES VERIFIKASI PENDAFTAR
    |--------------------------------------------------------------------------
    */

    public function verifikasi(
        Request $request,
        PencariKerja $pencariKerja
    ) {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );

        $data = $request->validate([
            'aksi' => [
                'required',
                'in:DISETUJUI,PERLU PERBAIKAN,DITOLAK',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:5000',
                'required_if:aksi,PERLU PERBAIKAN,DITOLAK',
            ],
        ], [
            'aksi.required' => 'Silakan pilih keputusan verifikasi.',
            'aksi.in' => 'Keputusan verifikasi tidak valid.',
            'catatan.required_if' => 'Catatan wajib diisi untuk perbaikan atau penolakan.',
        ]);

        if (
            in_array(
                $pencariKerja->status,
                ['DITOLAK', 'AK/I TERBIT'],
                true
            )
        ) {
            return back()->with(
                'error',
                'Pendaftaran ini sudah ditolak atau AK/I sudah terbit.'
            );
        }

        if (
            !in_array(
                $pencariKerja->status,
                [
                    'MENUNGGU VERIFIKASI',
                    'PERLU PERBAIKAN',
                ],
                true
            )
        ) {
            return back()->with(
                'error',
                'Status pendaftar tidak dapat diverifikasi saat ini.'
            );
        }

        DB::transaction(function () use ($data, $pencariKerja) {
            VerifikasiPencariKerja::create([
                'pencarikerjaid' => $pencariKerja->id,
                'adminid' => Auth::id(),
                'aksi' => $data['aksi'],
                'catatan' => $data['catatan'] ?? null,
                'tanggalverifikasi' => now(),
            ]);

            if ($data['aksi'] === 'DISETUJUI') {
                $pencariKerja->update([
                    'status' => 'MENUNGGU PENERBITAN',
                    'catatan' => null,
                ]);
            } elseif ($data['aksi'] === 'PERLU PERBAIKAN') {
                $pencariKerja->update([
                    'status' => 'PERLU PERBAIKAN',
                    'catatan' => $data['catatan'],
                ]);

                PerbaikanPencariKerja::create([
                    'pencarikerjaid' => $pencariKerja->id,
                    'catatan' => $data['catatan'],
                    'status' => 'BELUM DIPERBAIKI',
                    'tanggalperbaikan' => now(),
                ]);
            } elseif ($data['aksi'] === 'DITOLAK') {
                $pencariKerja->update([
                    'status' => 'DITOLAK',
                    'catatan' => $data['catatan'],
                ]);
            }
        });

        return redirect()
            ->route('admin.pendaftar.show', $pencariKerja->id)
            ->with('success', 'Verifikasi pendaftar berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES HAPUS DATA PENDAFTAR
    |--------------------------------------------------------------------------
    */

    private function hapusDataPendaftar(
        PencariKerja $pencariKerja
    ) {
        $dokumen = $pencariKerja->dokumen()->get();

        $filePaths = [];

        foreach ($dokumen as $file) {
            if ($file->path) {
                $filePaths[] = $file->path;
            }
        }

        DB::transaction(function () use ($pencariKerja) {
            $pencariKerja
                ->laporanAki()
                ->delete();

            $pencariKerja
                ->aki()
                ->delete();

            $pencariKerja
                ->verifikasi()
                ->delete();

            $pencariKerja
                ->perbaikan()
                ->delete();

            $pencariKerja
                ->pendidikan()
                ->delete();

            $pencariKerja
                ->keahlian()
                ->delete();

            $pencariKerja
                ->dokumen()
                ->delete();

            $pencariKerja->delete();
        });

        foreach ($filePaths as $path) {
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }

            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
