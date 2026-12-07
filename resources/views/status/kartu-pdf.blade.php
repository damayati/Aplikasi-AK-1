<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu AK/I - Pencari Kerja</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 5mm;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
            font-size: 10px;
        }

        table {
            border-collapse: collapse;
        }

        /* UKURAN KERTAS: A4 LANDSCAPE */
        .halaman {
            width: 287mm;
            height: 200mm;
            padding: 4mm;
            border: 1px solid #222;
            overflow: hidden;
            position: relative;
            box-sizing: border-box;
            margin: 0 auto;
        }

        .halaman-depan {
            page-break-after: always;
            break-after: page;
        }

        .halaman-belakang {
            page-break-after: auto;
            break-after: auto;
        }

        /* =====================================
           HALAMAN DEPAN
        ===================================== */

        .layout-depan {
            width: 100%;
            height: 100%;
            table-layout: fixed;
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
            height: 185mm;
            border: 1px solid #222;
            padding: 13px;
        }

        .judul-ketentuan {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .isi-ketentuan {
            font-size: 11px;
            line-height: 1.8;
            text-align: justify;
        }

        .isi-ketentuan p {
            margin: 0 0 17px 0;
        }

        /* KOP INSTANSI */

        .kop {
            width: 100%;
            table-layout: fixed;
            border-bottom: 2px solid #222;
            padding-bottom: 8px;
        }

        .kolom-logo {
            width: 75px;
            text-align: center;
            vertical-align: middle;
        }

        .logo-instansi {
            width: 65px;
            height: 70px;
            object-fit: contain;
        }

        .nama-instansi {
            text-align: center;
            vertical-align: middle;
            font-size: 14px;
            font-weight: bold;
            line-height: 1.5;
            padding: 0 5px;
        }

        .nama-instansi .pemerintah {
            font-size: 15px;
        }

        .nama-instansi .dinas {
            font-size: 14px;
        }

        .nama-instansi .alamat-instansi {
            font-size: 9px;
            font-weight: normal;
        }

        .kolom-label-aki {
            width: 75px;
            vertical-align: top;
            text-align: center;
        }

        .label-aki {
            border: 1px solid #222;
            padding: 7px 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .judul-kartu {
            border: 1px solid #222;
            margin-top: 10px;
            margin-bottom: 10px;
            padding: 9px 5px;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
        }

        .judul-kecil {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .nomor-pendaftaran {
            border: 1px solid #222;
            padding: 9px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* NIK */

        .nik {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 13px;
        }

        .nik td {
            border: 1px solid #222;
            height: 27px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
        }

        /* FOTO DAN IDENTITAS */

        .identitas {
            width: 100%;
            table-layout: fixed;
        }

        .kolom-foto {
            width: 29%;
            text-align: center;
            vertical-align: top;
            padding-right: 9px;
        }

        .kolom-data {
            width: 71%;
            vertical-align: top;
        }

        .bingkai-foto {
            width: 32mm;
            height: 42mm;
            border: 1px solid #222;
            margin: 0 auto;
            padding: 1px;
        }

        .bingkai-foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .label-foto {
            font-size: 10px;
            font-weight: bold;
            margin-top: 6px;
        }

        .baris-data {
            width: 100%;
            table-layout: fixed;
            font-size: 10px;
        }

        .baris-data td {
            padding: 8px 4px;
            vertical-align: middle;
            border-bottom: 1px dotted #333;
            line-height: 1.5;
        }

        .label-data {
            width: 32%;
            font-weight: bold;
        }

        .titik-dua {
            width: 4%;
            text-align: center;
        }

        .nilai-data {
            width: 64%;
            overflow-wrap: anywhere;
        }

        /* =====================================
           HALAMAN BELAKANG
        ===================================== */

        .judul-belakang {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .nomor-belakang {
            font-size: 10px;
            margin-bottom: 5px;
        }

        .layout-belakang {
            width: 100%;
            table-layout: fixed;
        }

        .belakang-kiri {
            width: 49%;
            vertical-align: top;
            padding-right: 10px;
        }

        .belakang-kanan {
            width: 51%;
            vertical-align: top;
            padding-left: 8px;
        }

        .subjudul {
            font-size: 10.5px;
            font-weight: bold;
            margin: 2px 0 4px;
        }

        /* TABEL LAPORAN */

        .tabel-laporan {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 5px;
        }

        .tabel-laporan th,
        .tabel-laporan td {
            border: 1px solid #222;
            padding: 3px 5px;
            vertical-align: middle;
        }

        .tabel-laporan th {
            text-align: center;
            font-size: 9px;
            line-height: 1.2;
            background: #eee;
        }

        .tabel-laporan td {
            height: 18mm;
            font-size: 10px;
        }

        .tengah {
            text-align: center;
        }

        /* PENDIDIKAN FORMAL */

        .tabel-pendidikan {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 5px;
        }

        .tabel-pendidikan th,
        .tabel-pendidikan td {
            border: 1px solid #222;
            padding: 3px 5px;
            vertical-align: middle;
        }

        .tabel-pendidikan th {
            background: #eee;
            text-align: center;
            font-size: 9px;
        }

        .tabel-pendidikan td {
            height: 16px;
            font-size: 10px;
        }

        /* KETERAMPILAN */

        .tabel-keterampilan {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 6px;
        }

        .tabel-keterampilan th,
        .tabel-keterampilan td {
            border: 1px solid #222;
            padding: 3px 5px;
            vertical-align: middle;
        }

        .tabel-keterampilan th {
            background: #eee;
            text-align: center;
            font-size: 9px;
        }

        .tabel-keterampilan td {
            height: 16px;
            font-size: 10px;
        }

        /* KOTAK PENERIMAAN */

        .kotak-terbit {
            border: 1px solid #222;
            height: 19mm;
            padding: 5px 8px;
            font-size: 9.5px;
            font-weight: bold;
            line-height: 1.8;
        }

        .garis-isian {
            display: inline-block;
            width: 55%;
            height: 8px;
            border-bottom: 1px dotted #222;
        }

        /* TANDA TANGAN (TANPA KOTAK) */

        .ttd-box {
            width: 100%;
            table-layout: fixed;
            margin-top: 12px;
        }

        .ttd-box td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 5px;
        }

        .jabatan {
            height: 24px;
            font-size: 8px;
            font-weight: bold;
            line-height: 1.25;
        }

        .gambar-ttd {
            height: 30px;
            margin: 2px 0;
        }

        .gambar-ttd img {
            max-width: 95px;
            max-height: 28px;
            object-fit: contain;
        }

        .nama-ttd {
            font-size: 9px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        .nip {
            font-size: 8px;
        }

        .catatan {
            font-size: 7.5px;
            font-style: italic;
            margin-top: 6px;
        }

        @media print {
            html, body {
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .halaman {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | GAMBAR LOGO DAN TANDA TANGAN
    |--------------------------------------------------------------------------
    | Gambar dibuat menjadi Base64 supaya dapat tampil saat dicetak.
    */

    $ambilGambar = function ($path) {
        if (!file_exists($path)) {
            return null;
        }

        $mime = mime_content_type($path) ?: 'image/png';

        return 'data:' . $mime . ';base64,' .
            base64_encode(file_get_contents($path));
    };

    $logoSrc = $ambilGambar(
        public_path('images/logo-aceh-tamiang.png')
    );

    $ttdRosnifah = $ambilGambar(
        public_path('images/ttd-rosnifah.png')
    );

    $ttdRita = $ambilGambar(
        public_path('images/ttd-rita.png')
    );

    /*
    |--------------------------------------------------------------------------
    | FOTO PENDAFTAR
    |--------------------------------------------------------------------------
    */

    $fotoSrc = null;

    if (!empty($fotoPath)) {
        if (filter_var($fotoPath, FILTER_VALIDATE_URL)) {
            $fotoSrc = $fotoPath;
        } elseif (file_exists($fotoPath)) {
            $fotoSrc = $ambilGambar($fotoPath);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DATA PENDAFTAR
    |--------------------------------------------------------------------------
    */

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
    $laporanData = $pencariKerja->laporanAki;

    $tanggalLahir = $pencariKerja->tanggallahir
        ? \Carbon\Carbon::parse($pencariKerja->tanggallahir)->format('d-m-Y')
        : '-';
@endphp


<!-- =====================================================
     HALAMAN 1 - BAGIAN DEPAN
===================================================== -->

<div class="halaman halaman-depan">

    <table class="layout-depan">
        <tr>

            <!-- KETENTUAN DI SEBELAH KIRI -->

            <td class="kolom-ketentuan">

                <div class="kotak-ketentuan">

                    <div class="judul-ketentuan">
                        KETENTUAN :
                    </div>

                    <div class="isi-ketentuan">

                        <p>
                            <strong>1.</strong>
                            Berlaku Nasional.
                        </p>

                        <p>
                            <strong>2.</strong>
                            Bila ada perubahan data/keterangan lainnya
                            atau telah mendapat pekerjaan harap segera melapor.
                        </p>

                        <p>
                            <strong>3.</strong>
                            Apabila pencari kerja yang bersangkutan telah
                            diterima bekerja maka instansi/perusahaan yang
                            menerima agar mengembalikan AK/I ini kepada
                            Dinas Tenaga Kerja dan Transmigrasi Kabupaten
                            Aceh Tamiang.
                        </p>

                        <p>
                            <strong>4.</strong>
                            Kartu ini berlaku selama 2 tahun dengan
                            keharusan melapor setiap 6 bulan sekali bagi
                            pencari kerja yang belum mendapat pekerjaan.
                        </p>

                    </div>

                </div>

            </td>


            <!-- IDENTITAS DI SEBELAH KANAN -->

            <td class="kolom-identitas">

                <!-- KOP PEMERINTAH KABUPATEN -->

                <table class="kop">
                    <tr>

                        <td class="kolom-logo">

                            @if($logoSrc)
                                <img
                                    src="{{ $logoSrc }}"
                                    class="logo-instansi"
                                    alt="Lambang Kabupaten Aceh Tamiang"
                                >
                            @else
                                <strong>LOGO TIDAK DITEMUKAN</strong>
                            @endif

                        </td>

                        <td class="nama-instansi">

                            <div class="pemerintah">
                                PEMERINTAH KABUPATEN ACEH TAMIANG
                            </div>

                            <div class="dinas">
                                DINAS TENAGA KERJA DAN TRANSMIGRASI
                            </div>

                            <div class="alamat-instansi">
                                Komplek Perkantoran Pemkab. Aceh Tamiang Kec. Karang Baru
                            </div>

                        </td>

                        <td class="kolom-label-aki">
                            <div class="label-aki">
                                KARTU AK/I
                            </div>
                        </td>

                    </tr>
                </table>


                <!-- JUDUL KARTU -->

                <div class="judul-kartu">
                    KARTU TANDA BUKTI PENDAFTARAN PENCARI KERJA
                </div>


                <!-- NOMOR PENDAFTARAN -->

                <div class="judul-kecil">
                    No. Pendaftaran Pencari Kerja
                </div>

                <div class="nomor-pendaftaran">
                    {{ $pencariKerja->nomorpendaftaran }}
                </div>


                <!-- NIK -->

                <div class="judul-kecil">
                    No. Induk Kependudukan
                </div>

                <table class="nik">
                    <tr>
                        @for($i = 0; $i < 16; $i++)
                            <td>{{ $nikDigits[$i] ?? '' }}</td>
                        @endfor
                    </tr>
                </table>


                <!-- FOTO DAN IDENTITAS -->

                <table class="identitas">
                    <tr>

                        <td class="kolom-foto">

                            <div class="bingkai-foto">

                                @if($fotoSrc)
                                    <img
                                        src="{{ $fotoSrc }}"
                                        alt="Foto Pencari Kerja"
                                    >
                                @else
                                    <div style="padding-top: 35px;">
                                        PAS FOTO
                                        <br>
                                        3 X 4
                                    </div>
                                @endif

                            </div>

                            <div class="label-foto">
                                Pencari Kerja
                            </div>

                        </td>


                        <td class="kolom-data">

                            <table class="baris-data">

                                <tr>
                                    <td class="label-data">Nama Lengkap</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai-data">
                                        {{ $pencariKerja->namalengkap }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label-data">Tempat/Tgl Lahir</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai-data">
                                        {{ $pencariKerja->tempatlahir }},
                                        {{ $tanggalLahir }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label-data">Jenis Kelamin</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai-data">
                                        {{ $pencariKerja->jeniskelamin }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label-data">Status</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai-data">
                                        {{ $pencariKerja->statusperkawinan }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label-data">Agama</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai-data">
                                        {{ $pencariKerja->agama }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="label-data">Alamat</td>
                                    <td class="titik-dua">:</td>
                                    <td class="nilai-data">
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


<!-- =====================================================
     HALAMAN 2 - BAGIAN BELAKANG
===================================================== -->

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

            <!-- KOLOM KIRI: LAPORAN -->

            <td class="belakang-kiri">

                <div class="subjudul">
                    A. LAPORAN PENCARI KERJA
                </div>

                <table class="tabel-laporan">

                    <thead>
                        <tr>
                            <th style="width: 25%;">
                                LAPORAN
                            </th>

                            <th style="width: 32%;">
                                TGL - BULAN - TAHUN
                            </th>

                            <th style="width: 43%;">
                                Tanda Tangan Pengantar Kerja Petugas Pendaftar
                                (Cantumkan NIP)
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @for($i = 1; $i <= 3; $i++)

                            @php
                                $laporan = $laporanData->values()->get($i - 1);
                            @endphp

                            <tr>

                                <td class="tengah">
                                    {{ $i === 1 ? 'Pertama' : ($i === 2 ? 'Kedua' : 'Ketiga') }}
                                </td>

                                <td class="tengah">
                                    @if($laporan && $laporan->tanggal)
                                        {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d-m-Y') }}
                                    @endif
                                </td>

                                <td>
                                    {{ $laporan?->namapetugas ?? '' }}

                                    @if($laporan?->nippetugas)
                                        <br>
                                        NIP. {{ $laporan->nippetugas }}
                                    @endif
                                </td>

                            </tr>

                        @endfor

                    </tbody>

                </table>


                <!-- KOTAK DITERIMA DI -->

                <div class="kotak-terbit">

                    Diterima di :
                    <span class="garis-isian"></span>

                    <br>

                    Terhitung mulai Tanggal :
                    <span class="garis-isian"></span>

                </div>

            </td>


            <!-- KOLOM KANAN: PENDIDIKAN, KETERAMPILAN & TANDA TANGAN -->

            <td class="belakang-kanan">

                <div class="subjudul">
                    B. PENDIDIKAN FORMAL
                </div>

                <table class="tabel-pendidikan">

                    <thead>
                        <tr>
                            <th style="width: 8%;">No.</th>
                            <th style="width: 25%;">Pendidikan</th>
                            <th style="width: 42%;">Nama Sekolah</th>
                            <th style="width: 25%;">Tahun</th>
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
                                    {{ $pendidikan->namasekolah ?? '-' }}
                                </td>

                                <td class="tengah">
                                    {{ $pendidikan->tahunmasuk ?? '' }}
                                    -
                                    {{ $pendidikan->tahunlulus ?? '' }}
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

                <table class="tabel-keterampilan">

                    <thead>
                        <tr>
                            <th style="width: 10%;">No.</th>
                            <th style="width: 90%;">Jenis Keterampilan</th>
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
                                    {{ $keahlian?->keahlian?->nama
                                        ?? $keahlian?->namakeahlian
                                        ?? '' }}

                                    @if($keahlian?->keterangan)
                                        ({{ $keahlian->keterangan }})
                                    @endif
                                </td>

                            </tr>

                        @endfor

                    </tbody>

                </table>


                <!-- TANDA TANGAN PEJABAT DI SEBELAH KANAN BAWAH (TANPA KOTAK) -->

                <table class="ttd-box">
                    <tr>

                        <td>

                            <div class="jabatan">
                                KEPALA BIDANG PELATIHAN
                                <br>
                                DAN PRODUKTIVITAS TENAGA KERJA
                            </div>

                            <div class="gambar-ttd">
                                @if($ttdRosnifah)
                                    <img src="{{ $ttdRosnifah }}" alt="Tanda tangan Rosnifah">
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
                                @if($ttdRita)
                                    <img src="{{ $ttdRita }}" alt="Tanda tangan Rita">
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
            </td>

        </tr>
    </table>

</div>

</body>
</html>