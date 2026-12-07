
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Cek Status AK/I</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(ellipse at 85% 20%, rgba(0, 100, 65, .25), transparent 45%),
                linear-gradient(115deg, #303039 0%, #172d28 55%, #002c20 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 18px;
            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 760px;
            margin: auto;
        }

        .card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #08745b, #00533f 75%, #064432);
            border: 1px solid #d7c936;
            border-top: 4px solid #f5df32;
            border-radius: 25px;
            padding: 42px 48px 38px;
            text-align: center;
            box-shadow:
                0 12px 0 rgba(0, 35, 25, .65),
                0 25px 45px rgba(0, 0, 0, .35),
                0 0 25px rgba(255, 213, 35, .08);
        }

        .content {
            position: relative;
            z-index: 1;
        }

        .icon-wrapper {
            width: 76px;
            height: 76px;
            margin: 0 auto 21px;
            border-radius: 22px;
            background: rgba(255, 219, 45, .13);
            border: 1px solid rgba(255, 222, 48, .45);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffe64c;
        }

        .icon-wrapper svg {
            width: 39px;
            height: 39px;
        }

        h1 {
            color: #ffe23f;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .subtitle {
            color: #e5f2ec;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 27px;
        }

        .nomor-box {
            background: rgba(0, 35, 27, .35);
            border: 1px solid rgba(221, 215, 123, .45);
            border-radius: 13px;
            padding: 19px 15px;
            margin-bottom: 25px;
        }

        .nomor-label {
            color: #d7e9df;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .nomor {
            color: #ffe34a;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: .6px;
            overflow-wrap: anywhere;
        }

        .status-heading {
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 13px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 22px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .4px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }

        .status svg {
            width: 18px;
            height: 18px;
        }

        .menunggu {
            background: #fff2bf;
            color: #805400;
            border-color: #f9d85a;
        }

        .perbaikan,
        .ditolak {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }

        .terbit {
            background: #bbf7d0;
            color: #065f46;
            border-color: #4ade80;
        }

        .info {
            color: #ecfdf5;
            font-size: 14px;
            line-height: 1.8;
            max-width: 560px;
            margin: 0 auto 25px;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 27px;
        }

        .back,
        .cetak {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 47px;
            padding: 12px 21px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            transition: .25s;
        }

        .back {
            background: rgba(0, 35, 27, .45);
            border: 1px solid rgba(255, 230, 100, .65);
            color: #ffe66a;
        }

        .back:hover {
            background: rgba(0, 35, 27, .75);
            color: #fff;
            transform: translateY(-2px);
        }

        .cetak {
            background: linear-gradient(135deg, #ffdf32, #ff9f13);
            color: #263b24;
            box-shadow:
                0 4px 0 #b86b08,
                0 9px 18px rgba(255, 174, 22, .2);
        }

        .cetak:hover {
            background: linear-gradient(135deg, #ffeb54, #ffad24);
            transform: translateY(-3px);
            box-shadow:
                0 6px 0 #b86b08,
                0 13px 22px rgba(255, 174, 22, .3);
        }

        .back svg,
        .cetak svg {
            width: 17px;
            height: 17px;
        }

        .footer {
            text-align: center;
            margin-top: 23px;
            color: rgba(255, 255, 255, .65);
            font-size: 11px;
            letter-spacing: .3px;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 15px;
            }

            .card {
                padding: 32px 21px 29px;
                border-radius: 19px;
            }

            .icon-wrapper {
                width: 65px;
                height: 65px;
                margin-bottom: 18px;
            }

            h1 {
                font-size: 22px;
            }

            .subtitle,
            .info {
                font-size: 13px;
            }

            .nomor {
                font-size: 19px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .back,
            .cetak {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="content">

            <!-- IKON UTAMA -->
            <div class="icon-wrapper">
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7.5"></circle>
                    <path d="m16.5 16.5 4 4"></path>
                    <path d="M8.5 11h5"></path>
                    <path d="M11 8.5v5"></path>
                </svg>
            </div>

            <!-- JUDUL -->
            <h1>Hasil Cek Status Pendaftaran</h1>

            <p class="subtitle">
                Berikut adalah informasi perkembangan
                pendaftaran Kartu Tanda Bukti Pendaftaran
                Pencari Kerja (AK/I) kamu.
            </p>

            <!-- NOMOR PENDAFTARAN -->
            <div class="nomor-box">

                <p class="nomor-label">
                    Nomor Pendaftaran
                </p>

                <div class="nomor">
                    {{ $pencariKerja->nomorpendaftaran }}
                </div>

            </div>

            <!-- STATUS PENDAFTARAN -->
            <p class="status-heading">
                Status Pendaftaran
            </p>

            @php
                $status = $pencariKerja->status;
            @endphp

            @if($status === 'AK/I TERBIT')

                <div class="status terbit">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.5"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6"></path>
                    </svg>

                    AK/I TERBIT
                </div>

                <p class="info">
                    Selamat! Kartu AK/I kamu sudah diterbitkan.
                    Silakan cetak atau unduh kartu AK/I melalui
                    tombol di bawah ini.
                </p>

                <div class="action-buttons">

                    <a href="{{ route('status.pdf') }}"
                       target="_blank"
                       class="cetak">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M6 9V2h12v7"></path>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <path d="M6 14h12v8H6z"></path>
                        </svg>

                        CETAK / UNDUH KARTU AK/I

                    </a>

                </div>

            @elseif($status === 'MENUNGGU PENERBITAN')

                <div class="status menunggu">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>

                    MENUNGGU PENERBITAN
                </div>

                <p class="info">
                    Pendaftaran kamu sudah disetujui dan sedang
                    menunggu proses penerbitan kartu AK/I oleh petugas.
                </p>

            @elseif($status === 'MENUNGGU VERIFIKASI')

                <div class="status menunggu">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>

                    MENUNGGU VERIFIKASI
                </div>

                <p class="info">
                    Data pendaftaran kamu sedang diperiksa oleh petugas.
                    Silakan menunggu proses verifikasi selesai.
                </p>

            @elseif($status === 'PERLU PERBAIKAN')

                <div class="status perbaikan">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M12 9v4"></path>
                        <path d="M12 17h.01"></path>
                        <path d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.6L13.7 3.9a2 2 0 0 0-3.4 0z"></path>
                    </svg>

                    PERLU PERBAIKAN
                </div>

                <p class="info">
                    Data pendaftaran kamu perlu diperbaiki.
                    Silakan hubungi petugas untuk mengetahui
                    bagian yang perlu diperbaiki.
                </p>

            @elseif($status === 'DITOLAK')

                <div class="status ditolak">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="m9 9 6 6m0-6-6 6"></path>
                    </svg>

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

            <!-- TOMBOL KEMBALI -->
            <div class="action-buttons">

                <a href="{{ route('status') }}" class="back">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M19 12H5"></path>
                        <path d="m12 19-7-7 7-7"></path>
                    </svg>

                    KEMBALI

                </a>

            </div>

        </div>

    </div>

    <div class="footer">
        Sistem Informasi Pendaftaran Kartu AK/I
    </div>

</div>

</body>
</html>
