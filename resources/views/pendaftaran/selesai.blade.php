<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran AK/I Berhasil</title>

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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .success-card {
            width: 100%;
            max-width: 650px;
            background: linear-gradient(155deg, #0b463a 0%, #05261f 100%);
            border: 1px solid rgba(52, 211, 153, 0.38);
            border-top: 6px solid #34d399;
            border-bottom: 12px solid #021410;
            border-radius: 28px;
            padding: 38px;
            box-shadow:
                0 30px 80px rgba(0, 0, 0, 0.65),
                0 0 50px rgba(16, 185, 129, 0.25);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .success-card::before {
            content: "";
            position: absolute;
            top: -30%;
            left: -15%;
            width: 130%;
            height: 55%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.09) 0%, rgba(255, 255, 255, 0) 100%);
            transform: rotate(-5deg);
            pointer-events: none;
        }

        .success-icon {
            width: 82px;
            height: 82px;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: linear-gradient(135deg, #34d399, #059669);
            color: #022c22;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 900;
            border-bottom: 5px solid #064e3b;
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.45);
            position: relative;
            z-index: 2;
        }

        .success-card h1 {
            margin: 0 0 8px;
            color: #fde047;
            font-size: 28px;
            font-weight: 900;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
        }

        .success-card .subtitle {
            margin: 0 0 28px;
            color: #d1fae5;
            font-size: 14.5px;
            line-height: 1.6;
            position: relative;
            z-index: 2;
        }

        .important {
            background: rgba(2, 23, 19, 0.85);
            border: 1px solid rgba(245, 158, 11, 0.4);
            border-left: 5px solid #f59e0b;
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 24px;
            color: #fef08a;
            font-size: 13.5px;
            line-height: 1.6;
            text-align: left;
            position: relative;
            z-index: 2;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .important-title {
            font-size: 15px;
            font-weight: 900;
            margin-bottom: 6px;
            color: #fde047;
        }

        .important strong {
            color: #ffffff;
        }

        .data-box {
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 22px;
            background: rgba(2, 23, 19, 0.75);
            position: relative;
            z-index: 2;
        }

        .data-item {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(52, 211, 153, 0.18);
            text-align: left;
        }

        .data-item:last-child {
            border-bottom: none;
        }

        .data-label {
            display: block;
            color: #a7f3d0;
            font-size: 12px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .data-value {
            display: block;
            color: #ffffff;
            font-size: 20px;
            font-weight: 900;
            letter-spacing: .5px;
            word-break: break-word;
        }

        .access-code {
            color: #fde047;
            letter-spacing: 3px;
            font-size: 25px;
            text-shadow: 0 0 16px rgba(251, 191, 36, 0.4);
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 30px;
            background: rgba(253, 224, 71, 0.18);
            border: 1px solid rgba(253, 224, 71, 0.45);
            color: #fef08a;
            font-size: 12px;
            font-weight: 800;
        }

        .copy-note {
            margin-top: 6px;
            color: #6ee7b7;
            font-size: 11.5px;
        }

        /* =========================
           BUTTONS 3D
        ========================= */

        .actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 26px;
            position: relative;
            z-index: 2;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: none;
            border-radius: 15px;
            padding: 14px 24px;
            font-size: 13.5px;
            font-weight: 900;
            letter-spacing: 0.4px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-home {
            background: rgba(255, 255, 255, 0.12);
            color: #ecfdf5;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: 5px solid rgba(0, 0, 0, 0.45);
        }

        .btn-home:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .btn-status {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #1f2937;
            border-top: 2px solid #fef9c3;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.5);
        }

        .btn-status:hover {
            box-shadow: 0 16px 34px rgba(251, 191, 36, 0.75);
        }

        .small-text {
            margin-top: 22px;
            color: #6ee7b7;
            font-size: 11.5px;
            line-height: 1.5;
            position: relative;
            z-index: 2;
        }

        @media(max-width: 600px) {
            .success-card {
                padding: 26px 20px;
            }

            .success-card h1 {
                font-size: 23px;
            }

            .data-value {
                font-size: 17px;
            }

            .access-code {
                font-size: 21px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

@php
    $hasil = session('pendaftaran_selesai', []);
@endphp


<div class="success-card">

    {{-- ICON --}}

    <div class="success-icon">
        ✓
    </div>


    {{-- JUDUL --}}

    <h1>
        Pendaftaran AK/I Berhasil!
    </h1>

    <p class="subtitle">
        Pendaftaran Anda telah berhasil dikirim
        dan sekarang sedang menunggu verifikasi Admin.
    </p>


    {{-- PERINGATAN --}}

    <div class="important">

        <div class="important-title">
            ⚠️ PENTING — SIMPAN DATA INI
        </div>

        Simpan atau catat
        <strong>Nomor Pendaftaran</strong>
        dan
        <strong>Kode Akses</strong>
        Anda.

        <br>

        Kedua data tersebut diperlukan untuk
        <strong>mengecek status pendaftaran AK/I</strong>
        di kemudian hari.

    </div>


    {{-- DATA PENDAFTARAN --}}

    <div class="data-box">

        <div class="data-item">

            <span class="data-label">
                Nama Pendaftar
            </span>

            <span class="data-value">
                {{ $hasil['namalengkap'] ?? '-' }}
            </span>

        </div>


        <div class="data-item">

            <span class="data-label">
                Nomor Pendaftaran Pencari Kerja
            </span>

            <span class="data-value">
                {{ $hasil['nomorpendaftaran'] ?? '-' }}
            </span>

        </div>


        <div class="data-item">

            <span class="data-label">
                Kode Akses
            </span>

            <span class="data-value access-code">
                {{ $hasil['kodeakses'] ?? '-' }}
            </span>

            <div class="copy-note">
                Simpan kode ini karena digunakan untuk Cek Status AK/I.
            </div>

        </div>


        <div class="data-item">

            <span class="data-label">
                Status Pendaftaran
            </span>

            <span class="status">
                MENUNGGU VERIFIKASI
            </span>

        </div>

    </div>


    {{-- TOMBOL --}}

    <div class="actions">

        <a
            href="{{ route('status') }}"
            class="btn btn-status"
        >
            🔎 CEK STATUS AK/I
        </a>


        <a
            href="{{ route('home') }}"
            class="btn btn-home"
        >
            🏠 KEMBALI KE BERANDA
        </a>

    </div>


    <div class="small-text">
        Nomor Pendaftaran dan Kode Akses bukan akun login.
        Gunakan keduanya hanya untuk mengakses informasi pendaftaran AK/I Anda.
    </div>

</div>

</body>

</html>