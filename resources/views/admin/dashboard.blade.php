@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<style>
/* =========================================================
   ADMIN DASHBOARD
   DARK PREMIUM NEON
========================================================= */

.dashboard-page {
    min-height: calc(100vh - 72px);
    padding: 26px;

    background:
        radial-gradient(
            circle at 8% 8%,
            rgba(16, 185, 129, .13),
            transparent 25%
        ),
        radial-gradient(
            circle at 88% 12%,
            rgba(56, 189, 248, .10),
            transparent 24%
        ),
        radial-gradient(
            circle at 50% 100%,
            rgba(167, 139, 250, .08),
            transparent 28%
        ),
        linear-gradient(
            135deg,
            #030b0a 0%,
            #061817 45%,
            #07121d 100%
        );

    color: #f8fafc;
}


/* =========================================================
   WELCOME
========================================================= */

.dashboard-welcome {
    position: relative;
    overflow: hidden;

    padding: 34px 36px;
    margin-bottom: 25px;

    border-radius: 24px;

    background:
        linear-gradient(
            120deg,
            #073c32 0%,
            #082d3b 48%,
            #181738 100%
        );

    border: 1px solid rgba(52, 211, 153, .35);

    box-shadow:
        0 18px 45px rgba(0, 0, 0, .40),
        inset 0 1px 0 rgba(255, 255, 255, .08);
}

.dashboard-welcome::before {
    content: "";

    position: absolute;

    width: 280px;
    height: 280px;

    right: -80px;
    top: -150px;

    border-radius: 50%;

    background:
        rgba(56, 189, 248, .10);

    box-shadow:
        0 0 100px rgba(56, 189, 248, .12);
}

.dashboard-welcome::after {
    content: "";

    position: absolute;

    left: 0;
    right: 0;
    bottom: 0;

    height: 3px;

    background:
        linear-gradient(
            90deg,
            transparent,
            #34d399,
            #38bdf8,
            #a78bfa,
            #fde047,
            transparent
        );
}

.dashboard-welcome-content {
    position: relative;
    z-index: 2;
}

.dashboard-welcome h1 {
    margin: 0 0 10px;

    color: #ffffff;

    font-size: 31px;
    line-height: 1.2;

    font-weight: 900;
    letter-spacing: -.6px;

    text-shadow:
        0 0 25px rgba(255, 255, 255, .08);
}

.dashboard-welcome p {
    margin: 0;

    color: #b6f7df;

    font-size: 15px;
    line-height: 1.8;

    font-weight: 500;
}


/* =========================================================
   STATISTIK
========================================================= */

.dashboard-stats {
    display: grid;

    grid-template-columns:
        repeat(5, minmax(0, 1fr));

    gap: 18px;

    margin-bottom: 25px;
}


/* KOTAK STAT */

.dashboard-stat {
    position: relative;

    min-height: 185px;

    display: flex;
    flex-direction: column;

    padding: 23px;

    overflow: hidden;

    border-radius: 21px;

    text-decoration: none;

    border: 1px solid rgba(255, 255, 255, .10);

    box-shadow:
        0 15px 35px rgba(0, 0, 0, .35),
        inset 0 1px 0 rgba(255, 255, 255, .07);

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}


/* GLOW BULAT */

.dashboard-stat::after {
    content: "";

    position: absolute;

    width: 130px;
    height: 130px;

    right: -55px;
    top: -55px;

    border-radius: 50%;

    background: rgba(255, 255, 255, .07);

    transition: .3s ease;
}


/* HOVER */

.dashboard-stat:hover {
    transform: translateY(-8px);

    border-color:
        rgba(255, 255, 255, .32);

    box-shadow:
        0 22px 45px rgba(0, 0, 0, .48),
        0 0 30px rgba(255, 255, 255, .05);
}

.dashboard-stat:hover::after {
    transform: scale(1.35);
}


/* =========================================================
   WARNA MASING-MASING KOTAK
========================================================= */

/* TOTAL - EMERALD */

.dashboard-stat:nth-child(1) {
    background:
        linear-gradient(
            145deg,
            #064e3b,
            #052b25 60%,
            #071b19
        );

    border-color:
        rgba(52, 211, 153, .35);
}

.dashboard-stat:nth-child(1) .dashboard-stat-icon {
    color: #34d399;
    background: rgba(52, 211, 153, .15);
    border-color: rgba(52, 211, 153, .30);
}


/* MENUNGGU - GOLD */

.dashboard-stat:nth-child(2) {
    background:
        linear-gradient(
            145deg,
            #493a08,
            #29230a 60%,
            #17170c
        );

    border-color:
        rgba(253, 224, 71, .35);
}

.dashboard-stat:nth-child(2) .dashboard-stat-icon {
    color: #fde047;
    background: rgba(253, 224, 71, .13);
    border-color: rgba(253, 224, 71, .30);
}


/* PERBAIKAN - PURPLE */

.dashboard-stat:nth-child(3) {
    background:
        linear-gradient(
            145deg,
            #38205f,
            #211537 60%,
            #130f22
        );

    border-color:
        rgba(167, 139, 250, .35);
}

.dashboard-stat:nth-child(3) .dashboard-stat-icon {
    color: #c4b5fd;
    background: rgba(167, 139, 250, .14);
    border-color: rgba(167, 139, 250, .30);
}


/* TERBIT - CYAN */

.dashboard-stat:nth-child(4) {
    background:
        linear-gradient(
            145deg,
            #073f55,
            #082a39 60%,
            #071a25
        );

    border-color:
        rgba(56, 189, 248, .35);
}

.dashboard-stat:nth-child(4) .dashboard-stat-icon {
    color: #38bdf8;
    background: rgba(56, 189, 248, .14);
    border-color: rgba(56, 189, 248, .30);
}


/* DITOLAK - CORAL */

.dashboard-stat:nth-child(5) {
    background:
        linear-gradient(
            145deg,
            #54232b,
            #32171e 60%,
            #1d1015
        );

    border-color:
        rgba(251, 113, 133, .35);
}

.dashboard-stat:nth-child(5) .dashboard-stat-icon {
    color: #fb7185;
    background: rgba(251, 113, 133, .13);
    border-color: rgba(251, 113, 133, .30);
}


/* =========================================================
   ICON
========================================================= */

.dashboard-stat-icon {
    position: relative;
    z-index: 2;

    width: 52px;
    height: 52px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 18px;

    border-radius: 15px;

    border: 1px solid;

    font-size: 24px;

    font-weight: 900;
}


/* =========================================================
   TEXT STATISTIK
========================================================= */

.dashboard-stat-title {
    position: relative;
    z-index: 2;

    margin-bottom: 9px;

    color: #dbeafe;

    font-size: 13px;

    font-weight: 700;

    letter-spacing: .1px;
}

.dashboard-stat-number {
    position: relative;
    z-index: 2;

    color: #ffffff;

    font-size: 38px;

    line-height: 1;

    font-weight: 900;

    letter-spacing: -.8px;

    text-shadow:
        0 3px 15px rgba(0, 0, 0, .25);
}


/* =========================================================
   ARROW
========================================================= */

.dashboard-stat-arrow {
    position: absolute;

    right: 22px;
    bottom: 21px;

    z-index: 3;

    color: #ffffff;

    font-size: 23px;

    font-weight: 900;

    opacity: .85;

    transition: .25s ease;
}

.dashboard-stat:hover .dashboard-stat-arrow {
    transform: translateX(6px);

    opacity: 1;
}


/* =========================================================
   SECTION BESAR
========================================================= */

.dashboard-section {
    position: relative;

    overflow: hidden;

    padding: 25px;

    margin-bottom: 25px;

    border-radius: 22px;

    background:
        linear-gradient(
            145deg,
            rgba(9, 30, 29, .98),
            rgba(6, 20, 30, .98)
        );

    border:
        1px solid rgba(148, 163, 184, .15);

    box-shadow:
        0 16px 40px rgba(0, 0, 0, .35),
        inset 0 1px 0 rgba(255, 255, 255, .05);
}

.dashboard-section::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;
    right: 0;

    height: 3px;

    background:
        linear-gradient(
            90deg,
            #34d399,
            #38bdf8,
            #a78bfa,
            #fde047
        );

    opacity: .8;
}


/* =========================================================
   HEADER SECTION
========================================================= */

.dashboard-section-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 15px;

    margin-bottom: 21px;
}

.dashboard-section-header h2 {
    margin: 0;

    color: #ffffff;

    font-size: 21px;

    font-weight: 900;

    letter-spacing: -.2px;
}

.dashboard-section-header h2::before {
    content: "";

    display: inline-block;

    width: 5px;
    height: 21px;

    margin-right: 10px;

    vertical-align: -3px;

    border-radius: 10px;

    background:
        linear-gradient(
            #34d399,
            #38bdf8
        );

    box-shadow:
        0 0 12px rgba(52, 211, 153, .45);
}

.dashboard-section-header span {
    padding: 7px 12px;

    border-radius: 20px;

    background:
        rgba(52, 211, 153, .08);

    border:
        1px solid rgba(52, 211, 153, .15);

    color: #86efac;

    font-size: 11px;

    font-weight: 700;
}


/* =========================================================
   TABLE
========================================================= */

.dashboard-table-wrapper {
    overflow-x: auto;

    border-radius: 16px;

    border:
        1px solid rgba(148, 163, 184, .12);

    background:
        rgba(0, 0, 0, .12);
}

.dashboard-table {
    width: 100%;

    min-width: 950px;

    border-collapse: collapse;
}

.dashboard-table th {
    padding: 15px;

    background:
        linear-gradient(
            90deg,
            rgba(16, 185, 129, .13),
            rgba(56, 189, 248, .08)
        );

    border-bottom:
        1px solid rgba(52, 211, 153, .18);

    color: #d1fae5;

    font-size: 12px;

    font-weight: 900;

    text-align: left;

    white-space: nowrap;
}

.dashboard-table td {
    padding: 15px;

    border-bottom:
        1px solid rgba(148, 163, 184, .09);

    color: #e2e8f0;

    font-size: 13px;

    font-weight: 500;

    white-space: nowrap;
}

.dashboard-table tbody tr {
    transition: .2s ease;
}

.dashboard-table tbody tr:hover {
    background:
        rgba(52, 211, 153, .055);
}

.dashboard-table tbody tr:last-child td {
    border-bottom: none;
}


/* =========================================================
   STATUS
========================================================= */

.dashboard-status {
    display: inline-flex;

    align-items: center;
    gap: 7px;

    padding: 7px 12px;

    border-radius: 20px;

    background:
        rgba(52, 211, 153, .10);

    border:
        1px solid rgba(52, 211, 153, .22);

    color: #86efac;

    font-size: 10px;

    font-weight: 900;
}

.dashboard-status::before {
    content: "";

    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: #34d399;

    box-shadow:
        0 0 10px rgba(52, 211, 153, .75);
}


/* =========================================================
   BUTTON LIHAT
========================================================= */

.dashboard-detail {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 6px;

    min-width: 70px;

    padding: 9px 13px;

    border-radius: 10px;

    background:
        linear-gradient(
            135deg,
            #059669,
            #047857
        );

    border:
        1px solid rgba(52, 211, 153, .35);

    color: #ffffff;

    text-decoration: none;

    font-size: 11px;

    font-weight: 900;

    transition: .2s ease;
}

.dashboard-detail:hover {
    transform: translateY(-2px);

    background:
        linear-gradient(
            135deg,
            #10b981,
            #059669
        );

    color: #ffffff;

    box-shadow:
        0 8px 20px rgba(16, 185, 129, .22);
}


/* =========================================================
   LAPORAN
========================================================= */

.dashboard-report-grid {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 18px;
}

.dashboard-report {
    position: relative;

    display: block;

    min-height: 190px;

    padding: 24px;

    overflow: hidden;

    border-radius: 18px;

    background:
        linear-gradient(
            145deg,
            #0b2925,
            #071c22
        );

    border:
        1px solid rgba(56, 189, 248, .16);

    text-decoration: none;

    transition: .25s ease;
}

.dashboard-report::after {
    content: "";

    position: absolute;

    width: 120px;
    height: 120px;

    right: -55px;
    bottom: -55px;

    border-radius: 50%;

    background:
        rgba(56, 189, 248, .07);
}

.dashboard-report:hover {
    transform: translateY(-6px);

    border-color:
        rgba(56, 189, 248, .45);

    box-shadow:
        0 18px 35px rgba(0, 0, 0, .35),
        0 0 25px rgba(56, 189, 248, .06);
}

.dashboard-report-icon {
    width: 53px;
    height: 53px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 17px;

    border-radius: 15px;

    background:
        rgba(56, 189, 248, .12);

    border:
        1px solid rgba(56, 189, 248, .25);

    color: #38bdf8;

    font-size: 23px;

    font-weight: 900;
}

.dashboard-report h3 {
    margin: 0 0 9px;

    color: #ffffff;

    font-size: 16px;

    font-weight: 900;
}

.dashboard-report p {
    margin: 0;

    max-width: 380px;

    color: #a7c9d5;

    font-size: 13px;

    line-height: 1.75;
}

.dashboard-report-link {
    display: block;

    margin-top: 17px;

    color: #fde047;

    font-size: 12px;

    font-weight: 900;
}


/* =========================================================
   INFORMASI SISTEM
========================================================= */

.dashboard-info {
    position: relative;

    padding: 27px;

    border-radius: 18px;

    background:
        linear-gradient(
            135deg,
            #10203a,
            #102a29 55%,
            #17233a
        );

    border:
        1px solid rgba(167, 139, 250, .25);

    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, .05);
}

.dashboard-info::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 5px;
    height: 100%;

    border-radius: 10px;

    background:
        linear-gradient(
            #a78bfa,
            #38bdf8,
            #34d399
        );
}

.dashboard-info h3 {
    margin: 0 0 10px;

    color: #c4b5fd;

    font-size: 19px;

    font-weight: 900;
}

.dashboard-info p {
    margin: 0;

    color: #dbeafe;

    font-size: 14px;

    line-height: 1.8;

    font-weight: 500;
}

.dashboard-info ul {
    margin: 17px 0 0;

    padding-left: 20px;

    color: #b9d8e7;

    font-size: 13px;

    line-height: 2;
}

.dashboard-info li::marker {
    color: #34d399;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1250px) {

    .dashboard-stats {
        grid-template-columns:
            repeat(3, 1fr);
    }

}

@media (max-width: 900px) {

    .dashboard-report-grid {
        grid-template-columns:
            repeat(2, 1fr);
    }

}

@media (max-width: 700px) {

    .dashboard-page {
        padding: 16px;
    }

    .dashboard-stats {
        grid-template-columns:
            repeat(2, 1fr);
    }

    .dashboard-report-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-welcome {
        padding: 26px;
    }

    .dashboard-welcome h1 {
        font-size: 25px;
    }

}

@media (max-width: 500px) {

    .dashboard-stats {
        grid-template-columns: 1fr;
    }

    .dashboard-stat {
        min-height: 165px;
    }

    .dashboard-section {
        padding: 18px;
    }

    .dashboard-section-header {
        align-items: flex-start;
        flex-direction: column;
    }

}
</style>


<div class="dashboard-page">


    {{-- =====================================================
         WELCOME
    ====================================================== --}}

    <div class="dashboard-welcome">

        <div class="dashboard-welcome-content">

            <h1>
                Selamat Datang,
                {{ auth()->user()->name ?? 'Admin' }}! 👋
            </h1>

            <p>
                Kelola, pantau, dan kendalikan seluruh proses
                pendaftaran pencari kerja AK/I melalui dashboard Admin.
            </p>

        </div>

    </div>


    {{-- =====================================================
         STATISTIK
    ====================================================== --}}

    <div class="dashboard-stats">


        {{-- TOTAL PENDAFTAR --}}

        <a
            href="{{ route('admin.pendaftar.index') }}"
            class="dashboard-stat"
        >

            <div class="dashboard-stat-icon">
                ♧
            </div>

            <div class="dashboard-stat-title">
                Total Pendaftar
            </div>

            <div class="dashboard-stat-number">
                {{ $totalPendaftar }}
            </div>

            <div class="dashboard-stat-arrow">
                →
            </div>

        </a>


        {{-- MENUNGGU VERIFIKASI --}}

        <a
            href="{{ route('admin.pendaftar.menunggu') }}"
            class="dashboard-stat"
        >

            <div class="dashboard-stat-icon">
                ◷
            </div>

            <div class="dashboard-stat-title">
                Menunggu Verifikasi
            </div>

            <div class="dashboard-stat-number">
                {{ $menungguVerifikasi }}
            </div>

            <div class="dashboard-stat-arrow">
                →
            </div>

        </a>


        {{-- PERLU PERBAIKAN --}}

        <a
            href="{{ route('admin.pendaftar.perbaikan') }}"
            class="dashboard-stat"
        >

            <div class="dashboard-stat-icon">
                ✎
            </div>

            <div class="dashboard-stat-title">
                Perlu Perbaikan
            </div>

            <div class="dashboard-stat-number">
                {{ $perluPerbaikan }}
            </div>

            <div class="dashboard-stat-arrow">
                →
            </div>

        </a>


        {{-- AK/I TERBIT --}}

        <a
            href="{{ route('admin.pendaftar.terbit') }}"
            class="dashboard-stat"
        >

            <div class="dashboard-stat-icon">
                ✓
            </div>

            <div class="dashboard-stat-title">
                AK/I Terbit
            </div>

            <div class="dashboard-stat-number">
                {{ $akiTerbit }}
            </div>

            <div class="dashboard-stat-arrow">
                →
            </div>

        </a>


        {{-- DITOLAK --}}

        <a
            href="{{ route('admin.pendaftar.ditolak') }}"
            class="dashboard-stat"
        >

            <div class="dashboard-stat-icon">
                ⊗
            </div>

            <div class="dashboard-stat-title">
                Ditolak
            </div>

            <div class="dashboard-stat-number">
                {{ $ditolak }}
            </div>

            <div class="dashboard-stat-arrow">
                →
            </div>

        </a>

    </div>


    {{-- =====================================================
         PENDAFTAR TERBARU
    ====================================================== --}}

    <div class="dashboard-section">

        <div class="dashboard-section-header">

            <h2>
                Pendaftar Terbaru
            </h2>

            <span>
                10 data terbaru
            </span>

        </div>


        <div class="dashboard-table-wrapper">

            <table class="dashboard-table">

                <thead>

                    <tr>

                        <th>
                            No
                        </th>

                        <th>
                            Nomor Pendaftaran
                        </th>

                        <th>
                            Nama Lengkap
                        </th>

                        <th>
                            NIK
                        </th>

                        <th>
                            Tanggal Daftar
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($pendaftarTerbaru as $pendaftar)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $pendaftar->nomorpendaftaran }}
                            </td>

                            <td>
                                {{ $pendaftar->namalengkap }}
                            </td>

                            <td>
                                {{ $pendaftar->nik }}
                            </td>

                            <td>
                                {{ optional($pendaftar->created_at)->format('d-m-Y') }}
                            </td>

                            <td>

                                <span class="dashboard-status">
                                    {{ $pendaftar->status }}
                                </span>

                            </td>

                            <td>

                                <a
                                    href="{{ route('admin.pendaftar.show', $pendaftar) }}"
                                    class="dashboard-detail"
                                >
                                    Lihat →
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                style="
                                    text-align:center;
                                    padding:40px;
                                    color:#94a3b8;
                                    font-size:14px;
                                "
                            >
                                Belum ada data pendaftar.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- =====================================================
         LAPORAN
    ====================================================== --}}

    <div class="dashboard-section">

        <div class="dashboard-section-header">

            <h2>
                Laporan
            </h2>

            <span>
                Pusat laporan sistem
            </span>

        </div>


        <div class="dashboard-report-grid">


            {{-- LAPORAN PENDAFTARAN --}}

            <a
                href="{{ route('admin.laporan.index') }}"
                class="dashboard-report"
            >

                <div class="dashboard-report-icon">
                    ▤
                </div>

                <h3>
                    Laporan Pendaftaran
                </h3>

                <p>
                    Melihat, memfilter, dan mencetak
                    laporan data pendaftaran pencari kerja.
                </p>

                <span class="dashboard-report-link">
                    Buka Laporan →
                </span>

            </a>


            {{-- LAPORAN AK/I --}}

            <a
                href="{{ route('admin.laporan-aki.index') }}"
                class="dashboard-report"
            >

                <div class="dashboard-report-icon">
                    ▥
                </div>

                <h3>
                    Laporan AK/I
                </h3>

                <p>
                    Melihat data AK/I yang telah diterbitkan
                    serta laporan penerbitannya.
                </p>

                <span class="dashboard-report-link">
                    Buka Laporan →
                </span>

            </a>


            {{-- REKAP STATISTIK --}}

            <a
                href="{{ route('admin.rekap-statistik.index') }}"
                class="dashboard-report"
            >

                <div class="dashboard-report-icon">
                    ▧
                </div>

                <h3>
                    Rekap & Statistik
                </h3>

                <p>
                    Melihat rekap keseluruhan data dan
                    statistik sistem secara lebih lengkap.
                </p>

                <span class="dashboard-report-link">
                    Buka Statistik →
                </span>

            </a>


        </div>

    </div>


    {{-- =====================================================
         INFORMASI SISTEM
    ====================================================== --}}

    <div class="dashboard-section">

        <div class="dashboard-info">

            <h3>
                ✦ Informasi Sistem
            </h3>

            <p>
                Dashboard Admin merupakan pusat kendali
                Sistem Informasi Pendaftaran Pencari Kerja AK/I.
                Admin memiliki akses untuk memantau pendaftaran,
                verifikasi, penerbitan AK/I, laporan, data master,
                dan pengelolaan pengguna.
            </p>

            <ul>

                <li>
                    Memantau jumlah seluruh pendaftar.
                </li>

                <li>
                    Memeriksa pendaftar yang menunggu verifikasi.
                </li>

                <li>
                    Memantau data yang membutuhkan perbaikan.
                </li>

                <li>
                    Memantau AK/I yang telah diterbitkan.
                </li>

                <li>
                    Melihat data pendaftar yang ditolak.
                </li>

                <li>
                    Mengakses laporan dan rekap statistik.
                </li>

                <li>
                    Mengelola data master sistem.
                </li>

                <li>
                    Mengelola akun Admin dan Petugas.
                </li>

            </ul>

        </div>

    </div>


</div>

@endsection