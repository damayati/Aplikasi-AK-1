
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu AK/I</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 5mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #111;
        }

        table {
            border-collapse: collapse;
        }

        .halaman {
            width: 100%;
            height: 190mm;
            border: 1px solid #222;
            padding: 5mm;
            position: relative;
        }

        .halaman-belakang {
            page-break-before: always;
        }

        /* =========================
           HALAMAN DEPAN
        ========================= */

        .layout-depan {
            width: 100%;
            height: 100%;
        }

        .kolom-ketentuan {
            width: 35%;
            vertical-align: top;
            padding-right: 10px;
        }

        .kolom-identitas {
            width: 65%;
            vertical-align: top;
        }

        .kotak-ketentuan {
            border: 1px solid #222;
            height: 178mm;
            padding: 13px;
        }

        .judul-ketentuan {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 17px;
        }

        .isi-ketentuan {
            font-size: 10px;
            line-height: 1.8;
            text-align: justify;
        }

        .isi-ketentuan div {
            margin-bottom: 15px;
        }

        .kop {
            width: 100%;
            border-bottom: 2px solid #222;
            padding-bottom: 8px;
        }

        .logo {
            width: 65px;
            text-align: center;
            vertical-align: middle;
        }

        .logo img {
            width: 52px;
            height: 58px;
        }

        .nama-instansi {
            text-align: center;
            vertical-align: middle;
            font-size: 12px;
            font-weight: bold;
            line-height: 1.6;
        }

        .label-aki {
            border: 1px solid #222;
            padding: 6px 4px;
            font-size: 10px;
            font-weight: bold;
            text-align: center;
        }

        .judul-kartu {
            border: 1px solid #222;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            padding: 8px 4px;
            margin-top: 9px;
            margin-bottom: 10px;
        }

        .judul-kecil {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .nomor-pendaftaran {
            border: 1px solid #222;
            padding: 8px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .nik {
            width: 100%;
            margin-bottom: 12px;
        }

        .nik td {
            border: 1px solid #222;
            width: 6.25%;
            height: 25px;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
        }

        .identitas {
            width: 100%;
        }

        .kolom-foto {
            width: 29%;
            vertical-align: top;
            text-align: center;
            padding-right: 10px;
        }

        .kolom-data {
            width: 71%;
            vertical-align: top;
        }

        .foto {
            width: 31mm;
            height: 41mm;
            border: 1px solid #222;
            margin: 0 auto;
            text-align: center;
            padding: 1px;
        }

        .foto img {
            width: 29mm;
            height: 39mm;
        }

        .label-foto {
            font-weight: bold;
            margin-top: 6px;
        }

        .baris-data {
            width: 100%;
        }

        .baris-data td {
            padding: 7px 3px;
            vertical-align: bottom;
        }

        .label {
            width: 34%;
            font-weight: bold;
        }

        .titik-dua {
            width: 3%;
            text-align: center;
        }

        .nilai {
            width: 63%;
            border-bottom: 1px dotted #333;
            padding-bottom: 4px;
        }

        /* =========================
           HALAMAN BELAKANG
        ========================= */

        .judul-belakang {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .nomor-belakang {
            margin-bottom: 10px;
            font-size: 9px;
        }

        .layout-belakang {
            width: 100%;
        }

        .belakang-kiri {
            width: 48%;
            vertical-align: top;
            padding-right: 9px;
        }

        .belakang-kanan {
            width: 52%;
            vertical-align: top;
            padding-left: 9px;
        }

        .subjudul {
            font-size: 10px;
            font-weight: bold;
            margin-top: 5px;
            margin-bottom: 7px;
        }

        .tabel {
            width: 100%;
            margin-bottom: 12px;
        }

        .tabel th,
        .tabel td {
            border: 1px solid #222;
            padding: 7px 5px;
            vertical-align: middle;
        }

        .tabel th {
            text-align: center;
            font-weight: bold;
            background-color: #eeeeee;
        }

        .tengah {
            text-align: center;
        }

        .laporan td {
            height: 34px;
        }

        .pendidikan td {
            height: 29px;
        }

        .keterampilan td {
            height: 29px;
        }

        .kotak-terbit {
            border: 1px solid #222;
            padding: 12px;
            height: 42mm;
            line-height: 2.5;
            font-weight: bold;
        }

        .garis-isian {
            display: inline-block;
            width: 60%;
            border-bottom: 1px dotted #222;
            height: 15px;
        }

        /* TANDA TANGAN */

        .ttd {
            width: 100%;
            margin-top: 12px;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 4px 15px;
        }

        .jabatan {
            height: 32px;
            font-weight: bold;
            line-height: 1.5;
        }

        .gambar-ttd {
            height: 42px;
            margin-top: 3px;
            margin-bottom: 3px;
        }

        .gambar-ttd img {
            max-width: 115px;
            max-height: 40px;
        }

        .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 4px;
        }

        .nip {
            font-size: 9px;
        }

        .catatan {
            font-size: 8px;
            font-style: italic;
            margin-top: 6px;
        }
    </style>
</head>

<body>

@php
    $logoPath = public_path('images/logo-aceh-tamiang.png');

    $ttdRosnifah = public_path('images/ttd-rosnifah.png');
    $ttdRita = public_path('images/ttd-rita.png');

    $nikDigits = str_split(
        preg_replace('/\D/', '', (string) $pencariKerja->nik)
    );

    $alamatLengkap = implode(', ', array_filter([
        $pencariKerja->alamat,
        $pencariKerja->desa,
        $pencariKerja->kecamatan,
        $pencariKerja->kabupaten,
        $pencariKerja->provinsi,
    ]));

    $pendidikanData = $pencariKerja->pendidikan;
    $keahlianData = $pencariKerja->keahlian;
@endphp

<!-- =========================
     HALAMAN DEPAN
========================= -->

<div class="halaman">

    <table class="layout-depan">
        <tr>

            <!-- KETENTUAN -->

            <td class="kolom-ketentuan">

                <div class="kotak-ketentuan">

                    <div class="judul-ketentuan">
                        KETENTUAN :
                    </div>

                    <div class="isi-ketentuan">

                        <div>
                            <strong>1.</strong>
                            Berlaku Nasional.
                        </div>

                        <div>
                            <strong>2.</strong>
                            Bila ada perubahan data/keterangan lainnya
                            atau telah mendapat pekerjaan harap segera melapor.
                        </div>

                        <div>
                            <strong>3.</strong>
                            Apabila pencari kerja yang bersangkutan telah
                            diterima bekerja maka instansi/perusahaan yang
                            menerima agar mengembalikan AK/I ini kepada
                            Dinas Tenaga Kerja dan Transmigrasi Kabupaten
                            Aceh Tamiang.
                        </div>

                        <div>
                            <strong>4.</strong>
                            Kartu ini berlaku selama 2 tahun dengan
                            keharusan melapor setiap 6 bulan sekali bagi
                            pencari kerja yang belum mendapat pekerjaan.
                        </div>

                    </div>

                </div>

            </td>

            <!-- IDENTITAS -->

            <td class="kolom-identitas">

                <table class="kop">
                    <tr>

                        <td class="logo">

                            @if(file_exists($logoPath))
                                <img src="{{ $logoPath }}">
                            @else
                                <strong>LOGO</strong>
                            @endif

                        </td>

                        <td class="nama-instansi">

                            PEMERINTAH KABUPATEN ACEH TAMIANG
                            <br>
                            DINAS TENAGA KERJA DAN TRANSMIGRASI

                        </td>

                        <td width="65">
                            <div class="label-aki">
                                KARTU AK/I
                            </div>
                        </td>

                    </tr>
                </table>

                <div class="judul-kartu">
                    KARTU TANDA BUKTI PENDAFTARAN PENCARI KERJA
                </div>

                <div class="judul-kecil">
                    No. Pendaftaran Pencari Kerja
                </div>

                <div class="nomor-pendaftaran">
                    {{ $pencariKerja->nomorpendaftaran }}
                </div>

                <div class="judul-kecil">
                    No Induk Kependudukan
                </div>

                <table class="nik">
                    <tr>
                        @for($i = 0; $i < 16; $i++)
                            <td>{{ $nikDigits[$i] ?? '' }}</td>
                        @endfor
                    </tr>
                </table>

                <table class="identitas">
                    <tr>

                        <td class="kolom-foto">

                            <div class="foto">

                                @if($fotoPath && file_exists($fotoPath))
                                    <img src="{{ $fotoPath }}">
                                @else
                                    <br><br>
                                    PAS FOTO
                                @endif

                            </div>

                            <div class="label-foto">
                                Pencari Kerja
                            </div>

                        </td>

                        <td class="kolom-data">

                            <table class="baris-data">

                                <tr>
                                    <td class="label">Nama Lengkap</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai">
                                        {{ $pencariKerja->namalengkap }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Tempat/Tgl Lahir</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai">
                                        {{ $pencariKerja->tempatlahir }},
                                        {{ $pencariKerja->tanggallahir?->format('d-m-Y') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Jenis Kelamin</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai">
                                        {{ $pencariKerja->jeniskelamin }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Status</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai">
                                        {{ $pencariKerja->statusperkawinan }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Agama</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai">
                                        {{ $pencariKerja->agama }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label">Alamat</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai">
                                        {{ $alamatLengkap }}
                                    </td>
                                </tr>

                            </table>

                        </td>

                    </tr>
                </table>

            </td>

        </tr>
    </table>

</div>

<!-- =========================
     HALAMAN BELAKANG
========================= -->

<div class="halaman halaman-belakang">

    <div class="judul-belakang">
        KARTU TANDA BUKTI PENDAFTARAN PENCARI KERJA
    </div>

    <div class="nomor-belakang">
        <strong>No. Pendaftaran:</strong>
        {{ $pencariKerja->nomorpendaftaran }}
    </div>

    <table class="layout-belakang">
        <tr>

            <!-- LAPORAN -->

            <td class="belakang-kiri">

                <div class="subjudul">
                    A. LAPORAN PENCARI KERJA
                </div>

                <table class="tabel laporan">

                    <thead>
                        <tr>
                            <th width="25%">LAPORAN</th>
                            <th width="35%">TGL - BULAN - TAHUN</th>
                            <th width="40%">
                                Tanda Tangan Pengantar Kerja Petugas Pendaftar
                                (Cantumkan NIP)
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @for($i = 1; $i <= 3; $i++)

                            @php
                                $laporan = $pencariKerja->laporanAki
                                    ->values()
                                    ->get($i - 1);
                            @endphp

                            <tr>

                                <td class="tengah">
                                    {{ $i === 1 ? 'Pertama' : ($i === 2 ? 'Kedua' : 'Ketiga') }}
                                </td>

                                <td class="tengah">
                                    {{ $laporan?->tanggal?->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $laporan?->namapetugas }}

                                    @if($laporan?->nippetugas)
                                        <br>
                                        <span class="catatan">
                                            NIP. {{ $laporan->nippetugas }}
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @endfor

                    </tbody>

                </table>

                <div class="kotak-terbit">

                    Diterima di :
                    <span class="garis-isian"></span>

                    <br>

                    Terhitung mulai Tanggal :
                    <span class="garis-isian"></span>

                </div>

            </td>

            <!-- PENDIDIKAN DAN KETERAMPILAN -->

            <td class="belakang-kanan">

                <div class="subjudul">
                    B. PENDIDIKAN FORMAL
                </div>

                <table class="tabel pendidikan">

                    <thead>
                        <tr>
                            <th width="8%">No.</th>
                            <th width="27%">Pendidikan</th>
                            <th width="40%">Nama Sekolah</th>
                            <th width="25%">Tahun</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pendidikanData as $index => $pendidikan)

                            <tr>

                                <td class="tengah">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    {{ $pendidikan->pendidikan?->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $pendidikan->namasekolah }}
                                </td>

                                <td class="tengah">
                                    {{ $pendidikan->tahunmasuk }}
                                    -
                                    {{ $pendidikan->tahunlulus }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="tengah">
                                    Belum ada data pendidikan
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="subjudul">
                    C. KETERAMPILAN
                </div>

                <table class="tabel keterampilan">

                    <thead>
                        <tr>
                            <th width="9%">No.</th>
                            <th width="91%">Jenis Keterampilan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @for($i = 0; $i < 3; $i++)

                            @php
                                $keahlian = $keahlianData->values()->get($i);
                            @endphp

                            <tr>

                                <td class="tengah">
                                    {{ $i + 1 }}
                                </td>

                                <td>
                                    {{ $keahlian?->keahlian?->nama ?? $keahlian?->namakeahlian ?? '' }}

                                    @if($keahlian?->keterangan)
                                        ({{ $keahlian->keterangan }})
                                    @endif
                                </td>

                            </tr>

                        @endfor

                    </tbody>

                </table>

            </td>

        </tr>
    </table>

    <!-- TANDA TANGAN PEJABAT -->

    <table class="ttd">

        <tr>

            <td>

                <div class="jabatan">
                    KEPALA BIDANG PELATIHAN
                    <br>
                    DAN PRODUKTIVITAS TENAGA KERJA
                </div>

                <div class="gambar-ttd">

                    @if(file_exists($ttdRosnifah))
                        <img src="{{ $ttdRosnifah }}">
                    @endif

                </div>

                <div class="nama-ttd">
                    ROSNIFAH, SKM. M.Kes
                </div>

                <div class="nip">
                    NIP. 19701012 199203 2 004
                </div>

            </td>

            <td>

                <div class="jabatan">
                    PENGANTAR KERJA / PETUGAS
                    <br>
                    ANTAR KERJA
                </div>

                <div class="gambar-ttd">

                    @if(file_exists($ttdRita))
                        <img src="{{ $ttdRita }}">
                    @endif

                </div>

                <div class="nama-ttd">
                    RITA DAMAYANTI, SE, M.AP
                </div>

                <div class="nip">
                    NIP. 19790329 200701 2 014
                </div>

            </td>

        </tr>

    </table>

    <div class="catatan">
        Tanda tangan dan stempel diisi oleh pejabat yang berwenang.
    </div>

</div>

</body>
</html>