<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Konfirmasi Data Pendaftaran AK/I</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Roboto, Arial, Helvetica, sans-serif;
            background-color: #041f1a;
            background-image:
                radial-gradient(circle at 12% 20%, rgba(16, 185, 129, 0.32), transparent 42%),
                radial-gradient(circle at 88% 75%, rgba(245, 158, 11, 0.25), transparent 45%),
                radial-gradient(circle at 85% 15%, rgba(236, 72, 153, 0.18), transparent 38%),
                radial-gradient(rgba(255, 255, 255, 0.08) 1.5px, transparent 1.5px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 26px 26px;
            color: #ffffff;
            line-height: 1.6;
        }

        /* =========================
           TOPBAR 3D EMERALD & GOLD
        ========================= */

        .topbar {
            background: linear-gradient(135deg, #064e3b 0%, #0f766e 100%);
            color: white;
            padding: 22px 24px;
            border-bottom: 5px solid #fbbf24;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        }

        .topbar-container {
            max-width: 1050px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #064e3b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 14px;
            border-bottom: 4px solid #92400e;
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.45);
            flex-shrink: 0;
        }

        .topbar h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 900;
            color: #ffffff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }

        .topbar p {
            margin: 3px 0 0;
            font-size: 13px;
            color: #a7f3d0;
        }

        .topbar-step-badge {
            background: rgba(253, 224, 71, 0.18);
            border: 1px solid rgba(253, 224, 71, 0.6);
            color: #fef08a;
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
            box-shadow: 0 0 16px rgba(251, 191, 36, 0.25);
        }

        .container {
            width: 96%;
            max-width: 1050px;
            margin: 36px auto 55px;
        }

        .page-title {
            text-align: center;
            margin-bottom: 28px;
        }

        .page-title h1 {
            margin: 0 0 7px;
            color: #fde047;
            font-size: 28px;
            font-weight: 900;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .page-title p {
            margin: 0;
            color: #d1fae5;
            font-size: 14px;
        }

        /* =========================
           CARD 3D GLOWING SECTIONS
        ========================= */

        .section {
            background: linear-gradient(155deg, #0b463a 0%, #05261f 100%);
            border: 1px solid rgba(52, 211, 153, 0.38);
            border-top: 6px solid #34d399;
            border-bottom: 10px solid #021410;
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow:
                0 20px 45px rgba(0, 0, 0, 0.5),
                0 0 30px rgba(16, 185, 129, 0.2);
            position: relative;
        }

        .section::before {
            content: "";
            position: absolute;
            top: -30%;
            left: -15%;
            width: 130%;
            height: 55%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0) 100%);
            transform: rotate(-5deg);
            pointer-events: none;
        }

        .section-title {
            background: rgba(2, 23, 19, 0.85);
            color: #fde047;
            padding: 16px 24px;
            font-size: 16px;
            font-weight: 900;
            border-bottom: 1px solid rgba(52, 211, 153, 0.25);
            position: relative;
            z-index: 2;
        }

        .section-body {
            padding: 24px;
            position: relative;
            z-index: 2;
        }

        /* IDENTITAS */

        .identity {
            display: grid;
            grid-template-columns: 135px 1fr;
            gap: 25px;
            align-items: start;
        }

        .photo-wrapper {
            display: flex;
            justify-content: center;
        }

        .photo {
            width: 110px;
            height: 145px;
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 12px;
            overflow: hidden;
            background: rgba(2, 23, 19, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a7f3d0;
            font-size: 11.5px;
            text-align: center;
            padding: 4px;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 8px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 25px;
        }

        .item {
            padding: 10px 0;
            border-bottom: 1px solid rgba(52, 211, 153, 0.18);
        }

        .item.full {
            grid-column: 1 / -1;
        }

        .label {
            display: block;
            color: #a7f3d0;
            font-size: 12px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .value {
            display: block;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.45;
            word-break: break-word;
        }

        /* PENDIDIKAN */

        .education {
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 14px;
            background: rgba(2, 23, 19, 0.7);
        }

        .education:last-child {
            margin-bottom: 0;
        }

        .education-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(52, 211, 153, 0.2);
        }

        .education-title {
            color: #fde047;
            font-size: 14.5px;
            font-weight: 800;
        }

        .badge {
            background: rgba(253, 224, 71, 0.18);
            border: 1px solid rgba(253, 224, 71, 0.45);
            color: #fef08a;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
        }

        /* KEAHLIAN */

        .skill {
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 14px;
            padding: 15px 18px;
            margin-bottom: 12px;
            background: rgba(2, 23, 19, 0.7);
        }

        .skill:last-child {
            margin-bottom: 0;
        }

        .skill-name {
            font-size: 14px;
            font-weight: 800;
            color: #fde047;
        }

        /* DOKUMEN */

        .documents {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .document {
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 14px;
            padding: 15px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            background: rgba(2, 23, 19, 0.7);
        }

        .document-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .uploaded {
            background: rgba(16, 185, 129, 0.25);
            border: 1px solid #34d399;
            color: #d1fae5;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* PERINGATAN */

        .notice {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(217, 119, 6, 0.3));
            border: 1px solid #f59e0b;
            border-left: 5px solid #fbbf24;
            color: #fef08a;
            border-radius: 16px;
            padding: 20px 22px;
            line-height: 1.6;
            font-size: 13.5px;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .notice-title {
            font-weight: 900;
            font-size: 15px;
            margin-bottom: 6px;
            color: #fde047;
        }

        .notice strong {
            color: #ffffff;
        }

        /* TOMBOL */

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-top: 22px;
            border-top: 2px dashed rgba(52, 211, 153, 0.3);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 26px;
            border-radius: 15px;
            border: none;
            font-size: 14px;
            font-weight: 900;
            letter-spacing: 0.4px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.12);
            color: #ecfdf5;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: 5px solid rgba(0, 0, 0, 0.45);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .btn-submit {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #1f2937;
            border-top: 2px solid #fef9c3;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.5);
            min-width: 230px;
        }

        .btn-submit:hover {
            box-shadow: 0 16px 34px rgba(251, 191, 36, 0.75);
        }

        .empty {
            border: 1.5px dashed rgba(52, 211, 153, 0.35);
            background: rgba(2, 23, 19, 0.5);
            padding: 18px;
            border-radius: 12px;
            color: #a7f3d0;
            text-align: center;
            font-size: 13.5px;
        }

        /* =====================================================
           MODAL KONFIRMASI KIRIM (3D GLOWING)
        ===================================================== */

        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(2, 16, 13, 0.82);
            backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            transition: all .25s ease;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-box {
            width: 100%;
            max-width: 620px;
            background: linear-gradient(155deg, #0b463a 0%, #05261f 100%);
            border: 1px solid rgba(52, 211, 153, 0.45);
            border-top: 6px solid #34d399;
            border-bottom: 12px solid #021410;
            border-radius: 28px;
            padding: 38px;
            text-align: center;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.65), 0 0 50px rgba(16, 185, 129, 0.3);
            transform: translateY(30px) scale(.94);
            transition: all .25s ease;
        }

        .modal-overlay.show .modal-box {
            transform: translateY(0) scale(1);
        }

        .modal-icon {
            width: 82px;
            height: 82px;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #064e3b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            border-bottom: 5px solid #92400e;
            box-shadow: 0 10px 24px rgba(245, 158, 11, 0.45);
        }

        .modal-box h2 {
            margin: 0 0 10px;
            color: #fde047;
            font-size: 26px;
            font-weight: 900;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .modal-subtitle {
            color: #d1fae5;
            font-size: 14.5px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .modal-warning {
            background: rgba(2, 23, 19, 0.85);
            border: 1px solid rgba(245, 158, 11, 0.4);
            border-left: 5px solid #f59e0b;
            border-radius: 14px;
            padding: 18px;
            text-align: left;
            color: #fef08a;
            font-size: 13.5px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .modal-warning-title {
            font-size: 15px;
            font-weight: 900;
            margin-bottom: 6px;
            color: #fde047;
        }

        .modal-check {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            text-align: left;
            background: rgba(2, 23, 19, 0.75);
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 26px;
            font-size: 13.5px;
            color: #d1fae5;
            line-height: 1.6;
            cursor: pointer;
        }

        .modal-check input {
            margin-top: 3px;
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            cursor: pointer;
            accent-color: #f59e0b;
        }

        .modal-actions {
            display: flex;
            gap: 14px;
            justify-content: center;
        }

        .modal-btn {
            border: none;
            border-radius: 15px;
            padding: 14px 24px;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 200px;
        }

        .modal-btn:hover {
            transform: translateY(-2px);
        }

        .modal-cancel {
            background: rgba(255, 255, 255, 0.12);
            color: #ecfdf5;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: 5px solid rgba(0, 0, 0, 0.45);
        }

        .modal-cancel:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .modal-submit {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #1f2937;
            border-top: 2px solid #fef9c3;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.5);
        }

        .modal-submit:hover {
            box-shadow: 0 16px 34px rgba(251, 191, 36, 0.75);
        }

        @media(max-width: 750px) {
            .topbar-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .identity {
                grid-template-columns: 1fr;
            }

            .photo-wrapper {
                justify-content: flex-start;
            }

            .grid,
            .documents {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .modal-box {
                padding: 26px 20px;
            }

            .modal-box h2 {
                font-size: 22px;
            }

            .modal-actions {
                flex-direction: column;
            }

            .modal-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-container">
            <div class="topbar-brand">
                <div class="topbar-logo">AK/I</div>
                <div>
                    <h1>Sistem Informasi Pendaftaran AK/I</h1>
                    <p>Kartu Tanda Bukti Pendaftaran Pencari Kerja Kabupaten Aceh Tamiang</p>
                </div>
            </div>
            <div class="topbar-step-badge">✨ Konfirmasi Akhir</div>
        </div>
    </div>

<div class="container">

    {{-- JUDUL --}}

    <div class="page-title">

        <h1>
            Konfirmasi Data Pendaftaran AK/I
        </h1>

        <p>
            Periksa kembali seluruh data Anda sebelum mengirim pendaftaran.
        </p>

    </div>


    {{-- =========================================================
1. DATA IDENTITAS
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            1. Data Identitas
        </div>

        <div class="section-body">

            <div class="identity">

                {{-- FOTO --}}

                <div class="photo-wrapper">

                    <div class="photo">

                        @php
                            $foto = $step6['foto'] ?? null;
                        @endphp

                        @if(!empty($foto))

                            <img
                                src="{{ asset('storage/' . $foto) }}"
                                alt="Foto Pendaftar"
                            >

                        @else

                            Foto belum tersedia

                        @endif

                    </div>

                </div>


                {{-- DATA IDENTITAS --}}

                <div class="grid">

                    <div class="item">

                        <span class="label">
                            NIK
                        </span>

                        <span class="value">
                            {{ $step1['nik'] ?? '-' }}
                        </span>

                    </div>


                    <div class="item">

                        <span class="label">
                            Nama Lengkap
                        </span>

                        <span class="value">
                            {{ $step1['namalengkap'] ?? '-' }}
                        </span>

                    </div>


                    <div class="item">

                        <span class="label">
                            Tempat Lahir
                        </span>

                        <span class="value">
                            {{ $step1['tempatlahir'] ?? '-' }}
                        </span>

                    </div>


                    <div class="item">

                        <span class="label">
                            Tanggal Lahir
                        </span>

                        <span class="value">

                            @if(!empty($step1['tanggallahir']))

                                {{ \Carbon\Carbon::parse($step1['tanggallahir'])->format('d-m-Y') }}

                            @else

                                -

                            @endif

                        </span>

                    </div>


                    <div class="item">

                        <span class="label">
                            Jenis Kelamin
                        </span>

                        <span class="value">
                            {{ $step1['jeniskelamin'] ?? '-' }}
                        </span>

                    </div>


                    <div class="item">

                        <span class="label">
                            Status Perkawinan
                        </span>

                        <span class="value">
                            {{ $step1['statusperkawinan'] ?? '-' }}
                        </span>

                    </div>


                    <div class="item">

                        <span class="label">
                            Agama
                        </span>

                        <span class="value">
                            {{ $step1['agama'] ?? '-' }}
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
2. ALAMAT
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            2. Data Alamat & Kontak
        </div>

        <div class="section-body">

            <div class="grid">

                <div class="item">

                    <span class="label">
                        Provinsi
                    </span>

                    <span class="value">
                        {{ $step2['provinsi'] ?? '-' }}
                    </span>

                </div>


                <div class="item">

                    <span class="label">
                        Kabupaten
                    </span>

                    <span class="value">
                        {{ $step2['kabupaten'] ?? '-' }}
                    </span>

                </div>


                <div class="item">

                    <span class="label">
                        Kecamatan
                    </span>

                    <span class="value">
                        {{ $step2['kecamatan'] ?? '-' }}
                    </span>

                </div>


                <div class="item">

                    <span class="label">
                        Desa
                    </span>

                    <span class="value">
                        {{ $step2['desa'] ?? '-' }}
                    </span>

                </div>


                <div class="item full">

                    <span class="label">
                        Alamat
                    </span>

                    <span class="value">
                        {{ $step2['alamat'] ?? '-' }}
                    </span>

                </div>


                <div class="item">

                    <span class="label">
                        Nomor HP
                    </span>

                    <span class="value">
                        {{ $step2['nohp'] ?? '-' }}
                    </span>

                </div>


                <div class="item">

                    <span class="label">
                        Email
                    </span>

                    <span class="value">
                        {{ $step2['email'] ?? '-' }}
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
3. PENDIDIKAN
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            3. Riwayat Pendidikan
        </div>

        <div class="section-body">

            @forelse($step3 as $index => $item)

                @php

                    $pendidikanMaster = null;
                    $jurusanMaster = null;

                    if (!empty($item['pendidikanid'])) {

                        $pendidikanMaster =
                            \App\Models\Pendidikan::find(
                                $item['pendidikanid']
                            );

                    }

                    if (!empty($item['jurusanid'])) {

                        $jurusanMaster =
                            \App\Models\Jurusan::find(
                                $item['jurusanid']
                            );

                    }

                @endphp


                <div class="education">

                    <div class="education-header">

                        <span class="education-title">
                            Pendidikan {{ $index + 1 }}
                        </span>

                        <span class="badge">
                            RIWAYAT PENDIDIKAN
                        </span>

                    </div>


                    <div class="grid">

                        <div class="item">

                            <span class="label">
                                Tingkat Pendidikan
                            </span>

                            <span class="value">
                                {{ $pendidikanMaster->nama ?? '-' }}
                            </span>

                        </div>


                        <div class="item">

                            <span class="label">
                                Jurusan
                            </span>

                            <span class="value">
                                {{ $jurusanMaster->nama ?? '-' }}
                            </span>

                        </div>


                        <div class="item">

                            <span class="label">
                                Sekolah / Perguruan Tinggi
                            </span>

                            <span class="value">
                                {{ $item['namasekolah'] ?? '-' }}
                            </span>

                        </div>


                        <div class="item">

                            <span class="label">
                                Program Studi
                            </span>

                            <span class="value">
                                {{ $item['programstudi'] ?? '-' }}
                            </span>

                        </div>


                        <div class="item">

                            <span class="label">
                                Tahun Masuk
                            </span>

                            <span class="value">
                                {{ $item['tahunmasuk'] ?? '-' }}
                            </span>

                        </div>


                        <div class="item">

                            <span class="label">
                                Tahun Lulus
                            </span>

                            <span class="value">
                                {{ $item['tahunlulus'] ?? '-' }}
                            </span>

                        </div>

                    </div>

                </div>

            @empty

                <div class="empty">
                    Belum ada data pendidikan.
                </div>

            @endforelse

        </div>

    </div>


    {{-- =========================================================
4. KEAHLIAN
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            4. Keahlian
        </div>

        <div class="section-body">

            @forelse($step4 as $index => $item)

                <div class="skill">

                    <div class="skill-name">

                        {{ $index + 1 }}.
                        {{ $item['namakeahlian'] ?? '-' }}

                    </div>

                    @if(!empty($item['keterangan']))

                        <div style="margin-top:7px;">

                            <span class="label">
                                Keterangan
                            </span>

                            <span class="value">
                                {{ $item['keterangan'] }}
                            </span>

                        </div>

                    @endif

                </div>

            @empty

                <div class="empty">
                    Belum ada data keahlian.
                </div>

            @endforelse

        </div>

    </div>


    {{-- =========================================================
5. PEKERJAAN
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            5. Data Pekerjaan
        </div>

        <div class="section-body">

            <div class="grid">

                <div class="item">

                    <span class="label">
                        Status Pekerjaan
                    </span>

                    <span class="value">
                        {{ $step5['statuspekerjaan'] ?? '-' }}
                    </span>

                </div>


                <div class="item">

                    <span class="label">
                        Diterima di / Penempatan
                    </span>

                    <span class="value">
                        {{ $step5['diterimadipenempatan'] ?? '-' }}
                    </span>

                </div>


                <div class="item">

                    <span class="label">
                        Tanggal Mulai / Penempatan
                    </span>

                    <span class="value">

                        @if(!empty($step5['tanggalpenempatan']))

                            {{ \Carbon\Carbon::parse($step5['tanggalpenempatan'])->format('d-m-Y') }}

                        @else

                            -

                        @endif

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
6. DOKUMEN
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            6. Dokumen Persyaratan
        </div>

        <div class="section-body">

            <div class="documents">

                @if(!empty($step6['foto']))

                    <div class="document">

                        <span class="document-name">
                            Pas Foto 3 × 4
                        </span>

                        <span class="uploaded">
                            TERUPLOAD
                        </span>

                    </div>

                @endif


                @if(!empty($step6['ktp']))

                    <div class="document">

                        <span class="document-name">
                            Kartu Tanda Penduduk (KTP)
                        </span>

                        <span class="uploaded">
                            TERUPLOAD
                        </span>

                    </div>

                @endif


                @if(!empty($step6['ijazah']))

                    <div class="document">

                        <span class="document-name">
                            Ijazah
                        </span>

                        <span class="uploaded">
                            TERUPLOAD
                        </span>

                    </div>

                @endif


                @if(!empty($step6['dokumenlainnya']))

                    <div class="document">

                        <span class="document-name">
                            Dokumen Lainnya
                        </span>

                        <span class="uploaded">
                            TERUPLOAD
                        </span>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- =========================================================
         PERINGATAN NOMOR & KODE AKSES
    ========================================================== --}}

    <div class="notice">

        <div class="notice-title">
            ⚠️ Penting Sebelum Mengirim Pendaftaran
        </div>

        Setelah Anda menekan tombol
        <strong>KIRIM PENDAFTARAN</strong>,
        sistem akan membuat
        <strong>Nomor Pendaftaran</strong> dan
        <strong>Kode Akses</strong> secara otomatis.

        <br>

        <strong>
            Jangan lupa menyimpan atau mencatat Nomor Pendaftaran dan Kode Akses tersebut.
        </strong>

        Data tersebut diperlukan untuk melakukan
        <strong>Cek Status AK/I</strong>
        pada halaman Cek Status.

    </div>


    {{-- =========================================================
         TOMBOL
    ========================================================== --}}

    <div class="actions">

        <a
            href="{{ route('pendaftaran.step6') }}"
            class="btn btn-back"
        >
            ← Kembali
        </a>


        {{-- FORM KIRIM --}}

        <form
            action="{{ route('pendaftaran.kirim') }}"
            method="POST"
            id="formKirimPendaftaran"
        >

            @csrf

            <button
                type="button"
                class="btn btn-submit"
                onclick="bukaModalKirim()"
            >
                ✓ KIRIM PENDAFTARAN
            </button>

        </form>

    </div>

</div>


{{-- =========================================================
     MODAL KONFIRMASI
========================================================= --}}

<div
    id="modalKirim"
    class="modal-overlay"
>

    <div
        class="modal-box"
        onclick="event.stopPropagation()"
    >

        <div class="modal-icon">
            ⚠️
        </div>

        <h2>
            Periksa Sebelum Mengirim
        </h2>

        <div class="modal-subtitle">

            Apakah Anda yakin seluruh data
            pendaftaran AK/I sudah benar?

            <br>

            Pastikan tidak ada data yang masih salah
            sebelum melanjutkan.

        </div>


        <div class="modal-warning">

            <div class="modal-warning-title">
                ⚠️ PENTING SEBELUM DIKIRIM
            </div>

            Setelah Anda menekan
            <strong>YA, KIRIM PENDAFTARAN</strong>,
            data pendaftaran akan disimpan ke dalam sistem.

            <br><br>

            Sistem akan membuat secara otomatis:

            <br>

            <strong>
                Nomor Pendaftaran Pencari Kerja
            </strong>

            dan

            <strong>
                Kode Akses
            </strong>

            <br><br>

            <strong>
                Simpan Nomor Pendaftaran dan Kode Akses
                tersebut dengan baik.
            </strong>

            <br>

            Data tersebut diperlukan untuk
            melakukan <strong>Cek Status AK/I</strong>.

        </div>


        <label
            class="modal-check"
            for="setujuKirim"
        >

            <input
                type="checkbox"
                id="setujuKirim"
            >

            <span>
                Saya sudah memeriksa seluruh data
                dan memastikan data yang saya masukkan
                sudah benar.
            </span>

        </label>


        <div class="modal-actions">

            <button
                type="button"
                class="modal-btn modal-cancel"
                onclick="tutupModalKirim()"
            >
                ← PERIKSA LAGI
            </button>


            <button
                type="button"
                class="modal-btn modal-submit"
                onclick="kirimPendaftaran()"
            >
                ✓ YA, KIRIM PENDAFTARAN
            </button>

        </div>

    </div>

</div>


<script>

    function bukaModalKirim() {

        const modal =
            document.getElementById('modalKirim');

        modal.classList.add('show');

        document.body.style.overflow = 'hidden';

    }


    function tutupModalKirim() {

        const modal =
            document.getElementById('modalKirim');

        modal.classList.remove('show');

        document.body.style.overflow = '';

    }


    function kirimPendaftaran() {

        const checkbox =
            document.getElementById('setujuKirim');

        if (!checkbox.checked) {

            alert(
                'Silakan centang pernyataan bahwa Anda sudah memeriksa seluruh data.'
            );

            return;

        }


        const form =
            document.getElementById('formKirimPendaftaran');

        form.submit();

    }


    document
        .getElementById('modalKirim')
        .addEventListener('click', function(event) {

            if (event.target === this) {

                tutupModalKirim();

            }

        });


    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            tutupModalKirim();

        }

    });

</script>

</body>

</html>