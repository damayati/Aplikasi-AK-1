@extends('layouts.admin')

@section('title', 'Detail Pendaftar - AK/I')

@section('content')

<style>


        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6fa;
            color: #1f2937;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 248px;
            background: #123e60;
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            overflow-y: auto;
        }

        .brand {
            height: 135px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-title {
            font-size: 23px;
            font-weight: bold;
        }

        .brand-subtitle {
            font-size: 13px;
            margin-top: 6px;
            opacity: .9;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            color: #a9c3d7;
            padding: 25px 22px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            padding: 12px 22px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #23648e;
        }

        .main {
            margin-left: 248px;
            width: calc(100% - 248px);
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .topbar-title {
            font-size: 22px;
            font-weight: bold;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #21658d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .admin-info strong {
            display: block;
            font-size: 14px;
        }

        .admin-info span {
            font-size: 12px;
            color: #6b7280;
        }

        .content {
    padding: 0;
}

        .back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #174f76;
            font-weight: bold;
            font-size: 14px;
        }

        .card {
            background: white;
            border: 1px solid #e1e6eb;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .card-header {
            background: #f8fafc;
            padding: 17px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-header h2 {
            margin: 0;
            font-size: 17px;
            color: #173f5f;
        }

        .card-body {
            padding: 22px;
        }

        .profile {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 30px;
        }

        .photo {
            width: 140px;
            height: 180px;
            border: 1px solid #d5dbe1;
            border-radius: 8px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #6b7280;
            text-align: center;
            font-size: 13px;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 35px;
        }

        .info {
            padding: 11px 0;
            border-bottom: 1px solid #edf0f3;
        }

        .label {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .value {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .menunggu {
            background: #fff4d6;
            color: #a16207;
        }

        .perbaikan {
            background: #e0ecff;
            color: #1d4ed8;
        }

        .terbit {
            background: #dcfce7;
            color: #15803d;
        }

        .ditolak {
            background: #fee2e2;
            color: #b91c1c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            background: #f8fafc;
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eef0f2;
            font-size: 13px;
        }

        .document {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #edf0f3;
        }

        .document:last-child {
            border-bottom: none;
        }

        .document-name {
            font-weight: bold;
            color: #173f5f;
        }

        .document-file {
            color: #64748b;
            font-size: 12px;
            margin-top: 4px;
            word-break: break-word;
        }

        .document-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-blue {
            background: #174f76;
            color: white;
        }

        .btn-green {
            background: #15803d;
            color: white;
        }

        .empty {
            color: #64748b;
            padding: 10px 0;
        }

        .btn-red {
            background: #b91c1c;
            color: white;
        }

        .btn-orange {
            background: #b45309;
            color: white;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
            color: #334155;
        }

        .form-control {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            background: white;
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .notice {
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .notice-success {
            background: #dcfce7;
            color: #166534;
        }

        .notice-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .notice-info {
            background: #eff6ff;
            color: #1d4ed8;
        }

        @media (max-width: 900px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                width: calc(100% - 210px);
            }

            .content {
                padding: 20px;
            }

            .profile {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

        }

    
</style>

            <a
                href="{{ route('admin.pendaftar.index') }}"
                class="back"
            >
                ← Kembali ke Data Pendaftar
            </a>


            {{-- IDENTITAS --}}

            <div class="card">

                <div class="card-header">

                    <h2>
                        1. Data Identitas
                    </h2>

                </div>

                <div class="card-body">

                    <div class="profile">

                        <div>

                            @php
                                $foto = $pencariKerja->dokumen
                                    ->firstWhere('jenisdokumen', 'foto');
                            @endphp


                            
<div class="photo">

    @if($foto)
        <img
            src="{{ asset('storage/' . $foto->path) }}"
            alt="Foto {{ $pencariKerja->namalengkap }}"
        >
    @else
        Foto belum tersedia
    @endif

</div>


                        </div>


                        <div class="info-grid">

                            <div class="info">

                                <span class="label">
                                    Nomor Pendaftaran
                                </span>

                                <span class="value">
                                    {{ $pencariKerja->nomorpendaftaran }}
                                </span>

                            </div>


                            <div class="info">

                                <span class="label">
                                    NIK
                                </span>

                                <span class="value">
                                    {{ $pencariKerja->nik }}
                                </span>

                            </div>


                            <div class="info">

                                <span class="label">
                                    Nama Lengkap
                                </span>

                                <span class="value">
                                    {{ $pencariKerja->namalengkap }}
                                </span>

                            </div>


                            <div class="info">

                                <span class="label">
                                    Tempat / Tanggal Lahir
                                </span>

                                <span class="value">

                                    {{ $pencariKerja->tempatlahir }}

                                    /

                                    {{ $pencariKerja->tanggallahir
                                        ? $pencariKerja->tanggallahir->format('d-m-Y')
                                        : '-' }}

                                </span>

                            </div>


                            <div class="info">

                                <span class="label">
                                    Jenis Kelamin
                                </span>

                                <span class="value">
                                    {{ $pencariKerja->jeniskelamin }}
                                </span>

                            </div>


                            <div class="info">

                                <span class="label">
                                    Status Perkawinan
                                </span>

                                <span class="value">
                                    {{ $pencariKerja->statusperkawinan }}
                                </span>

                            </div>


                            <div class="info">

                                <span class="label">
                                    Agama
                                </span>

                                <span class="value">
                                    {{ $pencariKerja->agama }}
                                </span>

                            </div>


                            <div class="info">

                                <span class="label">
                                    Status Pendaftaran
                                </span>

                                <span class="value">

                                    @if($pencariKerja->status === 'MENUNGGU VERIFIKASI')

                                        <span class="status menunggu">
                                            Menunggu Verifikasi
                                        </span>

                                    @elseif($pencariKerja->status === 'PERLU PERBAIKAN')

                                        <span class="status perbaikan">
                                            Perlu Perbaikan
                                        </span>

                                    @elseif($pencariKerja->status === 'AK/I TERBIT')

                                        <span class="status terbit">
                                            AK/I Terbit
                                        </span>

                                    @elseif($pencariKerja->status === 'DITOLAK')

                                        <span class="status ditolak">
                                            Ditolak
                                        </span>

                                    @elseif($pencariKerja->status === 'MENUNGGU PENERBITAN')

                                        <span class="status menunggu">
                                            Menunggu Penerbitan
                                        </span>

                                    @else

                                        {{ $pencariKerja->status }}

                                    @endif

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ALAMAT --}}

            <div class="card">

                <div class="card-header">
                    <h2>2. Data Alamat & Kontak</h2>
                </div>

                <div class="card-body">

                    <div class="info-grid">

                        <div class="info">
                            <span class="label">Provinsi</span>
                            <span class="value">
                                {{ $pencariKerja->provinsi }}
                            </span>
                        </div>

                        <div class="info">
                            <span class="label">Kabupaten</span>
                            <span class="value">
                                {{ $pencariKerja->kabupaten }}
                            </span>
                        </div>

                        <div class="info">
                            <span class="label">Kecamatan</span>
                            <span class="value">
                                {{ $pencariKerja->kecamatan }}
                            </span>
                        </div>

                        <div class="info">
                            <span class="label">Desa</span>
                            <span class="value">
                                {{ $pencariKerja->desa }}
                            </span>
                        </div>

                        <div class="info">
                            <span class="label">Alamat</span>
                            <span class="value">
                                {{ $pencariKerja->alamat }}
                            </span>
                        </div>

                        <div class="info">
                            <span class="label">Nomor HP</span>
                            <span class="value">
                                {{ $pencariKerja->nohp ?: '-' }}
                            </span>
                        </div>

                        <div class="info">
                            <span class="label">Email</span>
                            <span class="value">
                                {{ $pencariKerja->email ?: '-' }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>


            {{-- PENDIDIKAN --}}

            <div class="card">

                <div class="card-header">
                    <h2>3. Riwayat Pendidikan</h2>
                </div>

                <div class="card-body">

                    @if($pencariKerja->pendidikan->count())

                        <table>

                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Sekolah</th>
                                    <th>Program Studi</th>
                                    <th>Tahun Masuk</th>
                                    <th>Tahun Lulus</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($pencariKerja->pendidikan as $index => $pendidikan)

                                    <tr>

                                        <td>
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            {{ $pendidikan->namasekolah ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pendidikan->programstudi ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pendidikan->tahunmasuk ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pendidikan->tahunlulus ?? '-' }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    @else

                        <div class="empty">
                            Belum ada data pendidikan.
                        </div>

                    @endif

                </div>

            </div>


            {{-- KEAHLIAN --}}

            <div class="card">

                <div class="card-header">
                    <h2>4. Keahlian</h2>
                </div>

                <div class="card-body">

                    @if($pencariKerja->keahlian->count())

                        <table>

                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Keahlian</th>
                                    <th>Keterangan</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($pencariKerja->keahlian as $index => $keahlian)

                                    <tr>

                                        <td>
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            {{ $keahlian->namakeahlian ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $keahlian->keterangan ?? '-' }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    @else

                        <div class="empty">
                            Belum ada data keahlian.
                        </div>

                    @endif

                </div>

            </div>


            {{-- PEKERJAAN --}}

            <div class="card">

                <div class="card-header">
                    <h2>5. Informasi Pekerjaan</h2>
                </div>

                <div class="card-body">

                    <div class="info-grid">

                        <div class="info">

                            <span class="label">
                                Status Pekerjaan
                            </span>

                            <span class="value">
                                {{ $pencariKerja->statuspekerjaan ?: '-' }}
                            </span>

                        </div>

                        <div class="info">

                            <span class="label">
                                Diterima di / Penempatan
                            </span>

                            <span class="value">
                                {{ $pencariKerja->diterimadipenempatan ?: '-' }}
                            </span>

                        </div>

                        <div class="info">

                            <span class="label">
                                Tanggal Mulai / Penempatan
                            </span>

                            <span class="value">

                                {{ $pencariKerja->tanggalpenempatan
                                    ? $pencariKerja->tanggalpenempatan->format('d-m-Y')
                                    : '-' }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- DOKUMEN --}}

            <div class="card">

                <div class="card-header">
                    <h2>6. Dokumen Persyaratan</h2>
                </div>

                <div class="card-body">

                    @if($pencariKerja->dokumen->count())

                        @foreach($pencariKerja->dokumen as $dokumen)

                            <div class="document">

                                <div>

                                    <div class="document-name">
                                        {{ strtoupper($dokumen->jenisdokumen) }}
                                    </div>

                                    <div class="document-file">
                                        {{ $dokumen->namafile }}
                                    </div>

                                </div>


                                <div class="document-actions">

                                   <div class="document-actions">

    <div class="document-actions">

    <a
        href="{{ asset('storage/' . $dokumen->path) }}"
        target="_blank"
        class="btn btn-blue"
    >
        Lihat
    </a>

    <a
        href="{{ route('admin.pendaftar.dokumen.download', [
            'pencariKerja' => $pencariKerja->id,
            'dokumen' => $dokumen->id
        ]) }}"
        class="btn btn-green"
    >
        Download
    </a>

</div>
</div>

                                </div>

                            </div>

                        @endforeach

                    @else

                        <div class="empty">
                            Belum ada dokumen.
                        </div>

                    @endif

                </div>

            </div>


            {{-- INFORMASI PENDAFTARAN --}}

            <div class="card">

                <div class="card-header">
                    <h2>7. Informasi Pendaftaran</h2>
                </div>

                <div class="card-body">

                    <div class="info-grid">

                        <div class="info">

                            <span class="label">
                                Nomor Pendaftaran
                            </span>

                            <span class="value">
                                {{ $pencariKerja->nomorpendaftaran }}
                            </span>

                        </div>

                        <div class="info">

                            <span class="label">
                                Kode Akses
                            </span>

                            <span class="value">
                                {{ $pencariKerja->kodeakses }}
                            </span>

                        </div>

                        <div class="info">

                            <span class="label">
                                Tanggal & Waktu Pendaftaran
                            </span>

                            <span class="value">

                                {{ $pencariKerja->created_at
                                    ? $pencariKerja->created_at->format('d-m-Y H:i:s')
                                    : '-' }}

                            </span>

                        </div>

                        <div class="info">

                            <span class="label">
                                Catatan
                            </span>

                            <span class="value">
                                {{ $pencariKerja->catatan ?: '-' }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- PROSES VERIFIKASI --}}

            <div class="card">

                <div class="card-header">
                    <h2>8. Verifikasi Pendaftar</h2>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="notice notice-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="notice notice-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="notice notice-error">
                            <strong>Periksa kembali data berikut:</strong>
                            <ul style="margin-bottom: 0;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(in_array($pencariKerja->status, ['MENUNGGU VERIFIKASI', 'PERLU PERBAIKAN'], true))

                        <div class="notice notice-info">
                            Periksa identitas dan dokumen pendaftar terlebih dahulu, lalu pilih keputusan verifikasi.
                        </div>

                        <form
                            action="{{ route('admin.pendaftar.verifikasi', $pencariKerja->id) }}"
                            method="POST"
                        >
                            @csrf

                            <div class="form-group">
                                <label for="aksi">Keputusan Verifikasi</label>
                                <select
                                    name="aksi"
                                    id="aksi"
                                    class="form-control"
                                    required
                                >
                                    <option value="">-- Pilih Keputusan --</option>
                                    <option value="DISETUJUI" {{ old('aksi') === 'DISETUJUI' ? 'selected' : '' }}>
                                        Setujui Pendaftar
                                    </option>
                                    <option value="PERLU PERBAIKAN" {{ old('aksi') === 'PERLU PERBAIKAN' ? 'selected' : '' }}>
                                        Minta Perbaikan
                                    </option>
                                    <option value="DITOLAK" {{ old('aksi') === 'DITOLAK' ? 'selected' : '' }}>
                                        Tolak Pendaftaran
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="catatan">Catatan Admin</label>
                                <textarea
                                    name="catatan"
                                    id="catatan"
                                    class="form-control"
                                    maxlength="5000"
                                    placeholder="Isi alasan perbaikan atau penolakan. Wajib untuk keputusan Perlu Perbaikan atau Tolak."
                                >{{ old('catatan', $pencariKerja->catatan) }}</textarea>
                                <small style="display:block; margin-top:6px; color:#64748b;">
                                    Catatan wajib diisi jika memilih Perlu Perbaikan atau Tolak.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-blue">
                                Simpan Keputusan Verifikasi
                            </button>
                        </form>

                    
@elseif($pencariKerja->status === 'MENUNGGU PENERBITAN')

    <div class="notice notice-info">
        Pendaftar telah disetujui dan siap diterbitkan kartu AK/I.
    </div>

    <form
        action="{{ route('admin.pendaftar.terbitkan', $pencariKerja->id) }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin menerbitkan kartu AK/I untuk pendaftar ini?');"
    >
        @csrf

        <button type="submit" class="btn btn-green">
            Terbitkan AK/I
        </button>
    </form>

@elseif($pencariKerja->status === 'AK/I TERBIT')

    <div class="notice notice-success">
        AK/I untuk pendaftar ini sudah berhasil diterbitkan.
    </div>


                    @elseif($pencariKerja->status === 'DITOLAK')

                        <div class="notice notice-error">
                            Pendaftaran ini sudah ditolak. Verifikasi tidak dapat diproses ulang.
                        </div>

                    @endif

                    @if($pencariKerja->verifikasi && $pencariKerja->verifikasi->count())

                        <h3 style="font-size:15px; color:#173f5f; margin-top:28px;">
                            Riwayat Verifikasi
                        </h3>

                        <table>
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keputusan</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pencariKerja->verifikasi as $riwayat)
                                    <tr>
                                        <td>
                                            {{ $riwayat->tanggalverifikasi ? \Illuminate\Support\Carbon::parse($riwayat->tanggalverifikasi)->format('d-m-Y H:i') : '-' }}
                                        </td>
                                        <td>{{ $riwayat->aksi }}</td>
                                        <td>{{ $riwayat->catatan ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @endif

                </div>

            </div>


            <a
                href="{{ route('admin.pendaftar.index') }}"
                class="btn btn-back"
            >
                ← Kembali
            </a>

        @endsection