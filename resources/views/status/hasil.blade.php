<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Cek Status AK/I</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f8fc;
            color: #1e293b;
        }

        .container {
            max-width: 700px;
            margin: 70px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 35px;
            border: 1px solid #e5e7eb;
            text-align: center;
        }

        h1 {
            color: #123b69;
        }

        .nomor {
            font-weight: bold;
            margin: 20px 0;
            font-size: 20px;
            color: #123b69;
        }

        .status {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px 0 20px;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .perbaikan,
        .ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .terbit {
            background: #dcfce7;
            color: #166534;
        }

        .info {
            color: #64748b;
            line-height: 1.6;
        }

        .back,
        .cetak {
            display: inline-block;
            margin: 25px 5px 0;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back {
            background: #64748b;
        }

        .cetak {
            background: #123b69;
        }

        .back:hover {
            background: #475569;
        }

        .cetak:hover {
            background: #1e4f85;
        }

        @media (max-width: 500px) {
            .container {
                margin: 30px auto;
            }

            .card {
                padding: 25px 18px;
            }

            .back,
            .cetak {
                display: block;
                margin: 15px 0 0;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <h1>Hasil Cek Status Pendaftaran</h1>

        <p>Nomor Pendaftaran:</p>

        <div class="nomor">
            {{ $pencariKerja->nomorpendaftaran }}
        </div>

        <p>Status Pendaftaran:</p>

        @php
            $status = $pencariKerja->status;
        @endphp

        @if($status === 'AK/I TERBIT')

            <div class="status terbit">
                AK/I TERBIT
            </div>

            <p class="info">
                Selamat! Kartu AK/I kamu sudah diterbitkan.
                Silakan cetak atau unduh kartu AK/I melalui tombol di bawah ini.
            </p>

            <a href="{{ route('status.pdf') }}"
               target="_blank"
               class="cetak">
                CETAK / UNDUH KARTU AK/I
            </a>

        @elseif($status === 'MENUNGGU PENERBITAN')

            <div class="status menunggu">
                MENUNGGU PENERBITAN
            </div>

            <p class="info">
                Pendaftaran kamu sudah disetujui dan sedang menunggu
                proses penerbitan kartu AK/I oleh petugas.
            </p>

        @elseif($status === 'MENUNGGU VERIFIKASI')

            <div class="status menunggu">
                MENUNGGU VERIFIKASI
            </div>

            <p class="info">
                Data pendaftaran kamu sedang diperiksa oleh petugas.
            </p>

        @elseif($status === 'PERLU PERBAIKAN')

            <div class="status perbaikan">
                PERLU PERBAIKAN
            </div>

            <p class="info">
                Data pendaftaran kamu perlu diperbaiki.
                Silakan hubungi petugas untuk mengetahui bagian yang perlu diperbaiki.
            </p>

        @elseif($status === 'DITOLAK')

            <div class="status ditolak">
                DITOLAK
            </div>

            <p class="info">
                Mohon maaf, pendaftaran kamu belum dapat disetujui.
                Silakan hubungi petugas untuk informasi lebih lanjut.
            </p>

        @else

            <div class="status menunggu">
                {{ $status }}
            </div>

            <p class="info">
                Silakan hubungi petugas untuk informasi lebih lanjut.
            </p>

        @endif

        <a href="{{ route('status') }}" class="back">
            KEMBALI
        </a>

    </div>
</div>

</body>
</html>
