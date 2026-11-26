<?php

namespace App\Http\Controllers;

use App\Models\DokumenPencariKerja;
use App\Models\KeahlianPencariKerja;
use App\Models\Pendidikan;
use App\Models\PendidikanPencariKerja;
use App\Models\Jurusan;
use App\Models\Keahlian;
use App\Models\PencariKerja;
use App\Models\Agama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if (!session()->has('pendaftaran')) {
            session()->put('pendaftaran', []);
        }

        return redirect()->route('pendaftaran.step1');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 1 - IDENTITAS
    |--------------------------------------------------------------------------
    */

    public function step1()
    {
        $data = session('pendaftaran.step1', []);

        $agama = Agama::where('status', true)
            ->orderBy('nama')
            ->get();

        return view('pendaftaran.step1', compact('data', 'agama'));
    }

    public function step1Store(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
            'namalengkap' => ['required', 'string', 'max:150'],
            'tempatlahir' => ['required', 'string', 'max:100'],
            'tanggallahir' => ['required', 'date'],
            'jeniskelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'statusperkawinan' => ['required', 'string', 'max:50'],
            'agama' => ['required', 'string', 'exists:agama,nama'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'namalengkap.required' => 'Nama lengkap wajib diisi.',
            'tempatlahir.required' => 'Tempat lahir wajib diisi.',
            'tanggallahir.required' => 'Tanggal lahir wajib diisi.',
            'jeniskelamin.required' => 'Jenis kelamin wajib dipilih.',
            'statusperkawinan.required' => 'Status perkawinan wajib dipilih.',
            'agama.required' => 'Agama wajib dipilih.',
            'agama.exists' => 'Agama yang dipilih tidak tersedia.',
        ]);

        $pendaftaran = session()->get('pendaftaran', []);

        $pendaftaran['step1'] = $validated;

        session()->put('pendaftaran', $pendaftaran);

        return redirect()->route('pendaftaran.step2');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 2 - ALAMAT
    |--------------------------------------------------------------------------
    */

    public function step2()
    {
        $data = session('pendaftaran.step2', []);

        return view('pendaftaran.step2', compact('data'));
    }

    public function step2Store(Request $request)
    {
        $validated = $request->validate([
            'provinsi' => ['required', 'string', 'max:100'],
            'kabupaten' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'desa' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'nohp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
        ], [
            'provinsi.required' => 'Provinsi wajib diisi.',
            'kabupaten.required' => 'Kabupaten/Kota wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'desa.required' => 'Desa/Kelurahan wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $pendaftaran = session()->get('pendaftaran', []);

        $pendaftaran['step2'] = $validated;

        session()->put('pendaftaran', $pendaftaran);

        return redirect()->route('pendaftaran.step3');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 3 - PENDIDIKAN
    |--------------------------------------------------------------------------
    */

    public function step3()
    {
        $data = session('pendaftaran.step3', []);

        $pendidikan = Pendidikan::where('status', true)
            ->orderBy('nama')
            ->get();

        $jurusan = Jurusan::where('status', true)
            ->orderBy('nama')
            ->get();

        return view(
            'pendaftaran.step3',
            compact('data', 'pendidikan', 'jurusan')
        );
    }

    public function step3Store(Request $request)
    {
        $validated = $request->validate([
            'pendidikanid' => [
                'required',
                'integer',
                'exists:pendidikan,id',
            ],
            'jurusanid' => [
                'nullable',
                'integer',
                'exists:jurusan,id',
            ],
            'namasekolah' => [
                'required',
                'string',
                'max:200',
            ],
            'programstudi' => [
                'nullable',
                'string',
                'max:150',
            ],
            'tahunmasuk' => [
                'nullable',
                'integer',
                'digits:4',
            ],
            'tahunlulus' => [
                'nullable',
                'integer',
                'digits:4',
            ],
        ], [
            'pendidikanid.required' => 'Tingkat pendidikan wajib dipilih.',
            'pendidikanid.exists' => 'Tingkat pendidikan tidak valid.',
            'jurusanid.exists' => 'Jurusan tidak valid.',
            'namasekolah.required' => 'Nama sekolah/perguruan tinggi wajib diisi.',
            'tahunmasuk.digits' => 'Tahun masuk harus terdiri dari 4 angka.',
            'tahunlulus.digits' => 'Tahun lulus harus terdiri dari 4 angka.',
        ]);

        $pendaftaran = session()->get('pendaftaran', []);

        $riwayat = $pendaftaran['step3'] ?? [];

        if (count($riwayat) >= 1) {
            return redirect()
                ->route('pendaftaran.step3')
                ->with(
                    'error',
                    'Pendidikan hanya boleh diisi satu kali. Hapus data yang lama jika ingin menggantinya.'
                );
        }

        $validated['tahunmasuk'] = !empty($validated['tahunmasuk'])
            ? (string) $validated['tahunmasuk']
            : null;

        $validated['tahunlulus'] = !empty($validated['tahunlulus'])
            ? (string) $validated['tahunlulus']
            : null;

        $riwayat[] = $validated;

        $pendaftaran['step3'] = $riwayat;

        session()->put('pendaftaran', $pendaftaran);

        return redirect()
            ->route('pendaftaran.step3')
            ->with('success', 'Riwayat pendidikan berhasil ditambahkan.');
    }

    public function step3Remove($index)
    {
        $pendaftaran = session()->get('pendaftaran', []);

        $riwayat = $pendaftaran['step3'] ?? [];

        if (isset($riwayat[$index])) {
            unset($riwayat[$index]);

            $pendaftaran['step3'] = array_values($riwayat);

            session()->put('pendaftaran', $pendaftaran);
        }

        return redirect()->route('pendaftaran.step3');
    }

    public function step3Next()
    {
        $pendaftaran = session()->get('pendaftaran', []);

        $riwayat = $pendaftaran['step3'] ?? [];

        if (count($riwayat) === 0) {
            return redirect()
                ->route('pendaftaran.step3')
                ->with('error', 'Silakan tambahkan minimal satu riwayat pendidikan.');
        }

        return redirect()->route('pendaftaran.step4');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 4 - KEAHLIAN
    |--------------------------------------------------------------------------
    */

    public function step4()
    {
        $data = session('pendaftaran.step4', []);

        $keahlian = Keahlian::where('status', true)
            ->orderBy('nama')
            ->get();

        return view('pendaftaran.step4', compact('data', 'keahlian'));
    }

    public function step4Store(Request $request)
    {
        $validated = $request->validate([
            'keahlianid' => [
                'required',
                'integer',
                'exists:keahlian,id',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'keahlianid.required' => 'Keahlian wajib dipilih.',
            'keahlianid.exists' => 'Keahlian tidak valid.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ]);

        $item = Keahlian::where('id', $validated['keahlianid'])
            ->where('status', true)
            ->first();

        if (!$item) {
            return back()
                ->withErrors([
                    'keahlianid' => 'Keahlian tidak tersedia.',
                ])
                ->withInput();
        }

        $pendaftaran = session()->get('pendaftaran', []);

        $dataKeahlian = $pendaftaran['step4'] ?? [];

        foreach ($dataKeahlian as $data) {
            if (
                (int) ($data['keahlianid'] ?? 0)
                === (int) $validated['keahlianid']
            ) {
                return back()
                    ->withErrors([
                        'keahlianid' => 'Keahlian tersebut sudah ditambahkan.',
                    ])
                    ->withInput();
            }
        }

        $dataKeahlian[] = [
            'keahlianid' => $validated['keahlianid'],
            'namakeahlian' => $item->nama,
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        $pendaftaran['step4'] = $dataKeahlian;

        session()->put('pendaftaran', $pendaftaran);

        return redirect()
            ->route('pendaftaran.step4')
            ->with('success', 'Keahlian berhasil ditambahkan.');
    }

    public function step4Remove($index)
    {
        $pendaftaran = session()->get('pendaftaran', []);

        $dataKeahlian = $pendaftaran['step4'] ?? [];

        if (isset($dataKeahlian[$index])) {
            unset($dataKeahlian[$index]);

            $pendaftaran['step4'] = array_values($dataKeahlian);

            session()->put('pendaftaran', $pendaftaran);
        }

        return redirect()->route('pendaftaran.step4');
    }

    public function step4Next()
    {
        $pendaftaran = session()->get('pendaftaran', []);

        $dataKeahlian = $pendaftaran['step4'] ?? [];

        if (count($dataKeahlian) === 0) {
            return redirect()
                ->route('pendaftaran.step4')
                ->with('error', 'Silakan tambahkan minimal satu keahlian.');
        }

        return redirect()->route('pendaftaran.step5');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 5 - PEKERJAAN
    |--------------------------------------------------------------------------
    */

    public function step5()
    {
        $data = session('pendaftaran.step5', []);

        return view('pendaftaran.step5', compact('data'));
    }

    public function step5Store(Request $request)
    {
        $validated = $request->validate([
            'statuspekerjaan' => [
                'required',
                'string',
                'max:50',
            ],
            'diterimadipenempatan' => [
                'nullable',
                'string',
                'max:200',
            ],
            'tanggalpenempatan' => [
                'nullable',
                'date',
            ],
        ], [
            'statuspekerjaan.required' => 'Status pekerjaan wajib dipilih.',
            'statuspekerjaan.max' => 'Status pekerjaan maksimal 50 karakter.',
            'diterimadipenempatan.max' => 'Nama tempat kerja maksimal 200 karakter.',
            'tanggalpenempatan.date' => 'Tanggal mulai tidak valid.',
        ]);

        $pendaftaran = session()->get('pendaftaran', []);

        $pendaftaran['step5'] = $validated;

        session()->put('pendaftaran', $pendaftaran);

        return redirect()->route('pendaftaran.step6');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 6 - FOTO & DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function step6()
    {
        $data = session('pendaftaran.step6', []);

        return view('pendaftaran.step6', compact('data'));
    }

    public function step6Store(Request $request)
    {
        $request->validate([
            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
            'ktp' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
            'ijazah' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
            'dokumenlainnya' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'foto.required' => 'Pas foto wajib diunggah.',
            'foto.image' => 'Pas foto harus berupa gambar.',
            'foto.mimes' => 'Pas foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran pas foto maksimal 5 MB.',
            'ktp.required' => 'KTP wajib diunggah.',
            'ktp.mimes' => 'KTP harus berformat JPG, JPEG, PNG, atau PDF.',
            'ktp.max' => 'Ukuran KTP maksimal 5 MB.',
            'ijazah.required' => 'Ijazah wajib diunggah.',
            'ijazah.mimes' => 'Ijazah harus berformat JPG, JPEG, PNG, atau PDF.',
            'ijazah.max' => 'Ukuran ijazah maksimal 5 MB.',
            'dokumenlainnya.mimes' => 'Dokumen lainnya harus berformat JPG, JPEG, PNG, atau PDF.',
            'dokumenlainnya.max' => 'Dokumen lainnya maksimal 5 MB.',
        ]);

        $pendaftaran = session()->get('pendaftaran', []);

        $oldStep6 = $pendaftaran['step6'] ?? [];

        foreach ($oldStep6 as $path) {
            if (
                is_string($path)
                && $path !== ''
                && Storage::disk('public')->exists($path)
            ) {
                Storage::disk('public')->delete($path);
            }
        }

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('pendaftaran/foto', 'public');
        }

        $ktp = null;
        if ($request->hasFile('ktp')) {
            $ktp = $request->file('ktp')->store('pendaftaran/ktp', 'public');
        }

        $ijazah = null;
        if ($request->hasFile('ijazah')) {
            $ijazah = $request->file('ijazah')->store('pendaftaran/ijazah', 'public');
        }

        $dokumenlainnya = null;
        if ($request->hasFile('dokumenlainnya')) {
            $dokumenlainnya = $request->file('dokumenlainnya')->store('pendaftaran/dokumen', 'public');
        }

        $pendaftaran['step6'] = [
            'foto' => $foto,
            'ktp' => $ktp,
            'ijazah' => $ijazah,
            'dokumenlainnya' => $dokumenlainnya,
        ];

        session()->put('pendaftaran', $pendaftaran);

        return redirect()
            ->route('pendaftaran.konfirmasi')
            ->with(
                'success',
                'Foto dan dokumen berhasil diunggah. Silakan periksa kembali data pendaftaran.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 7 - KONFIRMASI
    |--------------------------------------------------------------------------
    */

    public function konfirmasi()
    {
        $pendaftaran = session()->get('pendaftaran', []);

        if (empty($pendaftaran)) {
            return redirect()
                ->route('pendaftaran.step1')
                ->with('error', 'Data pendaftaran belum tersedia.');
        }

        $step1 = $pendaftaran['step1'] ?? [];
        $step2 = $pendaftaran['step2'] ?? [];
        $step3 = $pendaftaran['step3'] ?? [];
        $step4 = $pendaftaran['step4'] ?? [];
        $step5 = $pendaftaran['step5'] ?? [];
        $step6 = $pendaftaran['step6'] ?? [];

        if (empty($step1)) {
            return redirect()
                ->route('pendaftaran.step1')
                ->with('error', 'Silakan lengkapi data identitas terlebih dahulu.');
        }

        if (empty($step2)) {
            return redirect()
                ->route('pendaftaran.step2')
                ->with('error', 'Silakan lengkapi data alamat terlebih dahulu.');
        }

        if (empty($step3)) {
            return redirect()
                ->route('pendaftaran.step3')
                ->with('error', 'Silakan tambahkan minimal satu riwayat pendidikan.');
        }

        if (empty($step4)) {
            return redirect()
                ->route('pendaftaran.step4')
                ->with('error', 'Silakan tambahkan minimal satu keahlian.');
        }

        if (empty($step5)) {
            return redirect()
                ->route('pendaftaran.step5')
                ->with('error', 'Silakan lengkapi data pekerjaan.');
        }

        if (empty($step6)) {
            return redirect()
                ->route('pendaftaran.step6')
                ->with('error', 'Silakan unggah foto dan dokumen terlebih dahulu.');
        }

        return view(
            'pendaftaran.konfirmasi',
            compact('step1', 'step2', 'step3', 'step4', 'step5', 'step6')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KIRIM PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function kirim(Request $request)
    {
        $pendaftaran = session()->get('pendaftaran', []);

        if (empty($pendaftaran)) {
            return redirect()
                ->route('pendaftaran.step1')
                ->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        $step1 = $pendaftaran['step1'] ?? [];
        $step2 = $pendaftaran['step2'] ?? [];
        $step3 = $pendaftaran['step3'] ?? [];
        $step4 = $pendaftaran['step4'] ?? [];
        $step5 = $pendaftaran['step5'] ?? [];
        $step6 = $pendaftaran['step6'] ?? [];

        if (
            empty($step1['nik']) ||
            empty($step1['namalengkap']) ||
            empty($step1['tempatlahir']) ||
            empty($step1['tanggallahir']) ||
            empty($step1['jeniskelamin']) ||
            empty($step1['statusperkawinan']) ||
            empty($step1['agama'])
        ) {
            return redirect()
                ->route('pendaftaran.step1')
                ->with('error', 'Data identitas belum lengkap.');
        }

        if (
            empty($step2['provinsi']) ||
            empty($step2['kabupaten']) ||
            empty($step2['kecamatan']) ||
            empty($step2['desa']) ||
            empty($step2['alamat'])
        ) {
            return redirect()
                ->route('pendaftaran.step2')
                ->with('error', 'Data alamat belum lengkap.');
        }

        if (empty($step3)) {
            return redirect()
                ->route('pendaftaran.step3')
                ->with('error', 'Data pendidikan belum lengkap.');
        }

        if (empty($step4)) {
            return redirect()
                ->route('pendaftaran.step4')
                ->with('error', 'Data keahlian belum lengkap.');
        }

        if (empty($step5)) {
            return redirect()
                ->route('pendaftaran.step5')
                ->with('error', 'Data pekerjaan belum lengkap.');
        }

        if (empty($step6['foto'])) {
            return redirect()
                ->route('pendaftaran.step6')
                ->with('error', 'Pas foto wajib diunggah.');
        }

        if (empty($step6['ktp'])) {
            return redirect()
                ->route('pendaftaran.step6')
                ->with('error', 'KTP wajib diunggah.');
        }

        if (empty($step6['ijazah'])) {
            return redirect()
                ->route('pendaftaran.step6')
                ->with('error', 'Ijazah wajib diunggah.');
        }

        if (
            PencariKerja::where('nik', $step1['nik'])->exists()
        ) {
            return redirect()
                ->route('pendaftaran.step1')
                ->with('error', 'NIK tersebut sudah terdaftar dalam sistem.');
        }

        $pencariKerja = DB::transaction(function () use (
            $step1,
            $step2,
            $step3,
            $step4,
            $step5,
            $step6
        ) {
            $nomorUrut = ((int) PencariKerja::max('id')) + 1;

            do {
                $nomorPendaftaran = 'AKI-' . date('Y') . '-' .
                    str_pad($nomorUrut, 6, '0', STR_PAD_LEFT);

                $nomorUrut++;
            } while (
                PencariKerja::where('nomorpendaftaran', $nomorPendaftaran)->exists()
            );

            do {
                $kodeAkses = strtoupper(Str::random(8));
            } while (
                PencariKerja::where('kodeakses', $kodeAkses)->exists()
            );

            $pencariKerja = PencariKerja::create([
                'nomorpendaftaran' => $nomorPendaftaran,
                'kodeakses' => $kodeAkses,
                'nik' => $step1['nik'],
                'namalengkap' => $step1['namalengkap'],
                'tempatlahir' => $step1['tempatlahir'],
                'tanggallahir' => $step1['tanggallahir'],
                'jeniskelamin' => $step1['jeniskelamin'],
                'statusperkawinan' => $step1['statusperkawinan'],
                'agama' => $step1['agama'],
                'alamat' => $step2['alamat'],
                'desa' => $step2['desa'],
                'kecamatan' => $step2['kecamatan'],
                'kabupaten' => $step2['kabupaten'],
                'provinsi' => $step2['provinsi'],
                'nohp' => $step2['nohp'] ?? null,
                'email' => $step2['email'] ?? null,
                'statuspekerjaan' => $step5['statuspekerjaan'] ?? null,
                'diterimadipenempatan' => $step5['diterimadipenempatan'] ?? null,
                'tanggalpenempatan' => $step5['tanggalpenempatan'] ?? null,
                'status' => 'MENUNGGU VERIFIKASI',
            ]);

            /*
            |--------------------------------------------------------------------------
            | RIWAYAT PENDIDIKAN
            |--------------------------------------------------------------------------
            */

            foreach ($step3 as $pendidikan) {
                PendidikanPencariKerja::create([
                    'pencarikerjaid' => $pencariKerja->id,
                    'pendidikanid' => $pendidikan['pendidikanid'] ?? null,
                    'jurusanid' => $pendidikan['jurusanid'] ?? null,
                    'namasekolah' => $pendidikan['namasekolah'] ?? null,
                    'programstudi' => $pendidikan['programstudi'] ?? null,
                    'tahunmasuk' => $pendidikan['tahunmasuk'] ?? null,
                    'tahunlulus' => $pendidikan['tahunlulus'] ?? null,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | KEAHLIAN
            |--------------------------------------------------------------------------
            */

            foreach ($step4 as $keahlian) {
                KeahlianPencariKerja::create([
                    'pencarikerjaid' => $pencariKerja->id,
                    'keahlianid' => $keahlian['keahlianid'] ?? null,
                    'namakeahlian' => $keahlian['namakeahlian'] ?? null,
                    'keterangan' => $keahlian['keterangan'] ?? null,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | DOKUMEN
            |--------------------------------------------------------------------------
            */

            $dokumen = [
                'foto' => $step6['foto'] ?? null,
                'ktp' => $step6['ktp'] ?? null,
                'ijazah' => $step6['ijazah'] ?? null,
                'dokumenlainnya' => $step6['dokumenlainnya'] ?? null,
            ];

            foreach ($dokumen as $jenis => $path) {
                if (empty($path)) {
                    continue;
                }

                DokumenPencariKerja::create([
                    'pencarikerjaid' => $pencariKerja->id,
                    'jenisdokumen' => $jenis,
                    'namafile' => basename($path),
                    'path' => $path,
                ]);
            }

            return $pencariKerja;
        });

        $hasilPendaftaran = [
            'namalengkap' => $pencariKerja->namalengkap,
            'nomorpendaftaran' => $pencariKerja->nomorpendaftaran,
            'kodeakses' => $pencariKerja->kodeakses,
        ];

        session()->forget('pendaftaran');

        return redirect()
            ->route('pendaftaran.selesai')
            ->with('pendaftaran_selesai', $hasilPendaftaran);
    }

    /*
    |--------------------------------------------------------------------------
    | SELESAI
    |--------------------------------------------------------------------------
    */

    public function selesai()
    {
        return view('pendaftaran.selesai');
    }
}
