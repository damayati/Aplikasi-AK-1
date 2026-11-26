@extends('layouts.admin')

@section('content')

@php
    $maksimum = max(1, max($dataPendaftaran ?: [0]));
    $totalGender = $lakiLaki + $perempuan;

    $persenLaki = $totalGender
        ? round(($lakiLaki / $totalGender) * 100)
        : 0;

    $persenPerempuan = $totalGender
        ? round(($perempuan / $totalGender) * 100)
        : 0;
@endphp

<div class="rekap-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="rekap-hero">

        <div class="hero-pattern"></div>

        <div class="hero-content">

            <div class="hero-icon">
                ▦
            </div>

            <div>
                <span class="hero-label">
                    DATA & ANALISIS
                </span>

                <h2>
                    Rekap & Statistik
                </h2>

                <p>
                    Ringkasan dan statistik data pendaftaran pencari kerja.
                </p>
            </div>

        </div>

        <button
            type="button"
            class="btn-cetak"
            onclick="window.print()"
        >
            <span>▤</span>
            Cetak Rekap
        </button>

    </div>


    {{-- =====================================================
         STATISTIK
    ====================================================== --}}
    <div class="statistik-grid">

        <div class="statistik-card total-card">

            <div class="card-light"></div>

            <div class="statistik-top">
                <div class="statistik-icon total-icon">
                    ▤
                </div>

                <span class="statistik-tag">
                    TOTAL
                </span>
            </div>

            <div class="statistik-data">
                <p>Total Pendaftar</p>

                <h2>
                    {{ $totalPendaftar }}
                </h2>

                <small>
                    Seluruh data pendaftar
                </small>
            </div>

        </div>


        <div class="statistik-card terbit-card">

            <div class="card-light"></div>

            <div class="statistik-top">
                <div class="statistik-icon terbit-icon">
                    ✓
                </div>

                <span class="statistik-tag">
                    SELESAI
                </span>
            </div>

            <div class="statistik-data">
                <p>AK/I Terbit</p>

                <h2>
                    {{ $totalAki }}
                </h2>

                <small>
                    Jumlah AK/I diterbitkan
                </small>
            </div>

        </div>


        <div class="statistik-card laki-card">

            <div class="card-light"></div>

            <div class="statistik-top">
                <div class="statistik-icon laki-icon">
                    ♂
                </div>

                <span class="statistik-tag">
                    {{ $persenLaki }}%
                </span>
            </div>

            <div class="statistik-data">
                <p>Laki-laki</p>

                <h2>
                    {{ $lakiLaki }}
                </h2>

                <small>
                    Pendaftar laki-laki
                </small>
            </div>

        </div>


        <div class="statistik-card perempuan-card">

            <div class="card-light"></div>

            <div class="statistik-top">
                <div class="statistik-icon perempuan-icon">
                    ♀
                </div>

                <span class="statistik-tag">
                    {{ $persenPerempuan }}%
                </span>
            </div>

            <div class="statistik-data">
                <p>Perempuan</p>

                <h2>
                    {{ $perempuan }}
                </h2>

                <small>
                    Pendaftar perempuan
                </small>
            </div>

        </div>

    </div>


    {{-- =====================================================
         GRAFIK
    ====================================================== --}}
    <div class="rekap-card grafik-card">

        <div class="rekap-card-heading">

            <div class="heading-title-group">

                <div class="section-icon grafik-icon">
                    ▥
                </div>

                <div>
                    <span class="section-mini-title">
                        TREND DATA
                    </span>

                    <h3>
                        Grafik Pendaftaran
                    </h3>

                    <p>
                        Perkembangan jumlah pendaftar selama 6 bulan terakhir.
                    </p>
                </div>

            </div>

            <span class="label-periode">
                ● 6 Bulan Terakhir
            </span>

        </div>


        <div class="grafik-area">

            <div class="grafik-grid-lines">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="grafik-kolom">

                @foreach ($dataPendaftaran as $index => $jumlah)

                    <div class="grafik-item">

                        <div class="grafik-angka">
                            {{ $jumlah }}
                        </div>

                        <div class="grafik-batang-area">

                            <div
                                class="grafik-batang"
                                style="height: {{ ($jumlah / $maksimum) * 100 }}%;"
                            >
                                <span class="batang-shine"></span>
                            </div>

                        </div>

                        <span class="grafik-label">
                            {{ $labelsBulan[$index] }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>

    </div>


    {{-- =====================================================
         DUA KOLOM
    ====================================================== --}}
    <div class="rekap-two-column">


        {{-- STATUS --}}
        <div class="rekap-card status-card">

            <div class="rekap-card-heading">

                <div class="heading-title-group">

                    <div class="section-icon status-icon">
                        ✓
                    </div>

                    <div>

                        <span class="section-mini-title">
                            STATUS DATA
                        </span>

                        <h3>
                            Rekapitulasi Berdasarkan Status
                        </h3>

                        <p>
                            Jumlah pencari kerja berdasarkan status pendaftaran.
                        </p>

                    </div>

                </div>

            </div>


            <div class="table-responsive">

                <table class="tabel-rekap">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Status Pendaftaran</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($rekapStatus as $status => $total)

                            @php
                                $statusLower = strtolower($status ?? '');

                                if (str_contains($statusLower, 'terbit')) {
                                    $statusClass = 'status-green';
                                } elseif (str_contains($statusLower, 'menunggu')) {
                                    $statusClass = 'status-yellow';
                                } elseif (str_contains($statusLower, 'perbaikan')) {
                                    $statusClass = 'status-purple';
                                } elseif (str_contains($statusLower, 'tolak')) {
                                    $statusClass = 'status-red';
                                } else {
                                    $statusClass = 'status-default';
                                }
                            @endphp

                            <tr>

                                <td class="nomor-status">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        <span class="status-dot"></span>
                                        {{ $status ?: 'Belum memiliki status' }}
                                    </span>
                                </td>

                                <td>
                                    <strong class="jumlah-status">
                                        {{ $total }}
                                    </strong>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="kosong">
                                    <div class="empty-small-icon">
                                        ▥
                                    </div>

                                    Belum ada data pendaftaran.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="2">
                                Total Pendaftar
                            </th>

                            <th>
                                <span class="total-footer">
                                    {{ $totalPendaftar }}
                                </span>
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>


        {{-- JENIS KELAMIN --}}
        <div class="rekap-card gender-card">

            <div class="rekap-card-heading">

                <div class="heading-title-group">

                    <div class="section-icon gender-icon">
                        ♡
                    </div>

                    <div>

                        <span class="section-mini-title">
                            KOMPOSISI DATA
                        </span>

                        <h3>
                            Rekapitulasi Jenis Kelamin
                        </h3>

                        <p>
                            Perbandingan jumlah pendaftar.
                        </p>

                    </div>

                </div>

            </div>


            <div class="gender-content">

                {{-- LAKI --}}
                <div class="gender-item">

                    <div class="gender-info">

                        <div class="gender-name">

                            <span class="gender-symbol laki-symbol">
                                ♂
                            </span>

                            <span>
                                Laki-laki
                            </span>

                        </div>

                        <strong>
                            {{ $lakiLaki }} orang
                        </strong>

                    </div>

                    <div class="progress-track">

                        <div
                            class="progress-fill laki-fill"
                            style="width: {{ $totalGender ? ($lakiLaki / $totalGender) * 100 : 0 }}%;"
                        ></div>

                    </div>

                    <div class="progress-meta">

                        <span>
                            Pendaftar laki-laki
                        </span>

                        <strong>
                            {{ $persenLaki }}%
                        </strong>

                    </div>

                </div>


                {{-- PEREMPUAN --}}
                <div class="gender-item">

                    <div class="gender-info">

                        <div class="gender-name">

                            <span class="gender-symbol perempuan-symbol">
                                ♀
                            </span>

                            <span>
                                Perempuan
                            </span>

                        </div>

                        <strong>
                            {{ $perempuan }} orang
                        </strong>

                    </div>

                    <div class="progress-track">

                        <div
                            class="progress-fill perempuan-fill"
                            style="width: {{ $totalGender ? ($perempuan / $totalGender) * 100 : 0 }}%;"
                        ></div>

                    </div>

                    <div class="progress-meta">

                        <span>
                            Pendaftar perempuan
                        </span>

                        <strong>
                            {{ $persenPerempuan }}%
                        </strong>

                    </div>

                </div>


                <div class="gender-total-box">

                    <span>
                        Total berdasarkan jenis kelamin
                    </span>

                    <strong>
                        {{ $totalGender }} orang
                    </strong>

                </div>

            </div>

        </div>

    </div>

</div>


<style>

/* =========================================================
   BASE
========================================================= */

.rekap-page {
    position: relative;
    padding: 5px 2px 35px;

    color: #e4f1ec;
}


/* =========================================================
   HERO
========================================================= */

.rekap-hero {
    position: relative;
    overflow: hidden;

    min-height: 125px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;

    padding: 22px 25px;
    margin-bottom: 20px;

    border-radius: 18px;

    background:
        radial-gradient(
            circle at 85% 15%,
            rgba(250,204,21,.13),
            transparent 22%
        ),
        radial-gradient(
            circle at 70% 100%,
            rgba(52,211,153,.12),
            transparent 25%
        ),
        linear-gradient(
            135deg,
            #052b24,
            #063d31 48%,
            #082f2a
        );

    border: 2px solid #17604f;

    box-shadow:
        0 12px 30px rgba(0,25,20,.20);
}

.hero-pattern {
    position: absolute;
    inset: 0;

    background-image:
        linear-gradient(
            135deg,
            transparent 25%,
            rgba(255,255,255,.025) 25%,
            rgba(255,255,255,.025) 50%,
            transparent 50%,
            transparent 75%,
            rgba(255,255,255,.018) 75%
        );

    background-size: 38px 38px;

    opacity: .6;
}

.hero-content {
    position: relative;
    z-index: 2;

    display: flex;
    align-items: center;
    gap: 15px;
}

.hero-icon {
    width: 55px;
    height: 55px;
    min-width: 55px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 15px;

    background:
        linear-gradient(
            145deg,
            #facc15,
            #dcae0c
        );

    color: #173d34;

    font-size: 26px;
    font-weight: 900;

    border: 2px solid rgba(255,255,255,.14);

    box-shadow:
        0 8px 20px rgba(250,204,21,.18);
}

.hero-label {
    display: block;

    margin-bottom: 3px;

    color: #facc15;

    font-size: 9px;
    font-weight: 900;

    letter-spacing: 1.5px;
}

.rekap-hero h2 {
    margin: 0 0 5px;

    color: #ffffff;

    font-size: 23px;
    font-weight: 900;
}

.rekap-hero p {
    margin: 0;

    color: #a8c3ba;

    font-size: 12px;
}

.btn-cetak {
    position: relative;
    z-index: 3;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    padding: 11px 16px;

    border: 2px solid #d8ad13;
    border-radius: 10px;

    background: #d9ae12;

    color: #183b32;

    font-size: 12px;
    font-weight: 900;

    cursor: pointer;

    box-shadow:
        0 6px 15px rgba(0,0,0,.15);

    transition: .2s ease;
}

.btn-cetak:hover {
    background: #f0c928;

    transform: translateY(-2px);
}


/* =========================================================
   STATISTIK
========================================================= */

.statistik-grid {
    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 15px;

    margin-bottom: 20px;
}

.statistik-card {
    position: relative;
    overflow: hidden;

    min-height: 155px;

    padding: 17px;

    border-radius: 16px;

    background:
        linear-gradient(
            145deg,
            #172824,
            #10201c
        );

    border: 2px solid #2b5148;

    box-shadow:
        0 9px 23px rgba(0,0,0,.12);

    transition: .2s ease;
}

.statistik-card:hover {
    transform: translateY(-3px);

    border-color: #3d7163;

    box-shadow:
        0 13px 28px rgba(0,0,0,.17);
}

.card-light {
    position: absolute;

    width: 120px;
    height: 120px;

    right: -50px;
    bottom: -55px;

    border-radius: 50%;

    opacity: .13;
}

.total-card .card-light {
    background: #60a5fa;
}

.terbit-card .card-light {
    background: #34d399;
}

.laki-card .card-light {
    background: #a78bfa;
}

.perempuan-card .card-light {
    background: #f472b6;
}

.statistik-top {
    position: relative;
    z-index: 2;

    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 15px;
}

.statistik-icon {
    width: 45px;
    height: 45px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    font-size: 21px;
    font-weight: 900;

    border: 2px solid;
}

.total-icon {
    background: #172e45;
    color: #60a5fa;
    border-color: #315b7f;
}

.terbit-icon {
    background: #123d31;
    color: #34d399;
    border-color: #28765e;
}

.laki-icon {
    background: #30274b;
    color: #b09aff;
    border-color: #5c4d8d;
}

.perempuan-icon {
    background: #47283d;
    color: #f78fbe;
    border-color: #7d4664;
}

.statistik-tag {
    padding: 5px 8px;

    border-radius: 999px;

    font-size: 9px;
    font-weight: 900;

    background: #1c332e;

    color: #9ab6ad;

    border: 1px solid #38584f;
}

.statistik-data {
    position: relative;
    z-index: 2;
}

.statistik-data p {
    margin: 0 0 3px;

    color: #9bb4ac;

    font-size: 11px;
    font-weight: 700;
}

.statistik-data h2 {
    margin: 0 0 3px;

    color: #f5fbf8;

    font-size: 30px;
    line-height: 1;

    font-weight: 900;
}

.statistik-data small {
    color: #718e84;

    font-size: 10px;
}


/* =========================================================
   CARD UMUM
========================================================= */

.rekap-card {
    position: relative;
    overflow: hidden;

    margin-bottom: 20px;

    background:
        linear-gradient(
            145deg,
            #162621,
            #0f1f1b
        );

    border: 2px solid #2b5148;

    border-radius: 18px;

    box-shadow:
        0 10px 27px rgba(0,0,0,.13);
}

.rekap-card-heading {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 15px;

    padding: 18px 21px;

    background:
        linear-gradient(
            90deg,
            #142b25,
            #172720
        );

    border-bottom: 2px solid #315a50;
}

.heading-title-group {
    display: flex;
    align-items: center;

    gap: 11px;
}

.section-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 11px;

    font-size: 16px;
    font-weight: 900;

    border: 2px solid;
}

.grafik-icon {
    background: #123b30;
    color: #34d399;
    border-color: #26775d;
}

.status-icon {
    background: #423817;
    color: #facc15;
    border-color: #7e6a1f;
}

.gender-icon {
    background: #352b4e;
    color: #b59cff;
    border-color: #62528f;
}

.section-mini-title {
    display: block;

    margin-bottom: 2px;

    color: #48d8a3;

    font-size: 8px;
    font-weight: 900;

    letter-spacing: 1px;
}

.rekap-card-heading h3 {
    margin: 0 0 3px;

    color: #edf8f4;

    font-size: 15px;
    font-weight: 900;
}

.rekap-card-heading p {
    margin: 0;

    color: #829e95;

    font-size: 11px;
    line-height: 1.5;
}

.label-periode {
    display: inline-flex;
    align-items: center;

    padding: 7px 11px;

    border-radius: 999px;

    background: #143b30;

    color: #54dba8;

    border: 1px solid #28775d;

    font-size: 10px;
    font-weight: 900;

    white-space: nowrap;
}


/* =========================================================
   GRAFIK
========================================================= */

.grafik-area {
    position: relative;

    height: 280px;

    padding: 25px 25px 17px;

    background:
        linear-gradient(
            180deg,
            #101f1c,
            #0e1b18
        );
}

.grafik-grid-lines {
    position: absolute;

    top: 25px;
    left: 25px;
    right: 25px;
    bottom: 45px;

    display: flex;
    flex-direction: column;
    justify-content: space-between;

    pointer-events: none;
}

.grafik-grid-lines span {
    width: 100%;

    border-top: 2px dashed #29453e;
}

.grafik-kolom {
    position: relative;
    z-index: 2;

    display: flex;

    height: 100%;

    justify-content: space-around;
    align-items: stretch;

    gap: 15px;

    border-bottom: 2px solid #46685f;
}

.grafik-item {
    flex: 1;

    display: flex;
    flex-direction: column;
    align-items: center;

    min-width: 0;
}

.grafik-angka {
    min-height: 18px;

    color: #d5ebe4;

    font-size: 11px;
    font-weight: 900;

    margin-bottom: 5px;
}

.grafik-batang-area {
    flex: 1;

    width: 100%;

    display: flex;
    align-items: flex-end;
    justify-content: center;
}

.grafik-batang {
    position: relative;

    width: min(58px, 70%);

    min-height: 6px;

    border-radius: 9px 9px 3px 3px;

    background:
        linear-gradient(
            180deg,
            #42e2a8,
            #07966b 55%,
            #047857
        );

    border: 1px solid #5aebbb;

    box-shadow:
        0 7px 17px rgba(5,150,105,.25);
}

.grafik-item:hover .grafik-batang {
    filter: brightness(1.12);

    transform: scaleX(1.06);
}

.batang-shine {
    position: absolute;

    top: 5px;
    left: 7px;
    right: 7px;

    height: 5px;

    border-radius: 20px;

    background: rgba(255,255,255,.28);
}

.grafik-label {
    color: #8ca79e;

    font-size: 10px;
    font-weight: 700;

    margin-top: 9px;
    margin-bottom: 6px;

    white-space: nowrap;
}


/* =========================================================
   DUA KOLOM
========================================================= */

.rekap-two-column {
    display: grid;

    grid-template-columns:
        minmax(0, 1.15fr)
        minmax(0, .85fr);

    gap: 20px;

    align-items: stretch;
}

.status-card,
.gender-card {
    margin-bottom: 0;
}


/* =========================================================
   TABEL STATUS
========================================================= */

.table-responsive {
    width: 100%;

    overflow-x: auto;

    background: #101f1b;
}

.tabel-rekap {
    width: 100%;

    border-collapse: separate;
    border-spacing: 0;

    min-width: 480px;
}

.tabel-rekap th {
    padding: 13px 14px;

    background: #1a322c;

    color: #b5cec5;

    font-size: 10px;
    font-weight: 900;

    text-transform: uppercase;
    letter-spacing: .35px;

    text-align: left;

    border-bottom: 2px solid #41665b;
    border-right: 2px solid #29483f;
}

.tabel-rekap th:first-child {
    border-left: 2px solid #29483f;
}

.tabel-rekap td {
    padding: 14px;

    color: #9eb7ae;

    font-size: 12px;

    background: #12221e;

    border-bottom: 2px solid #263f38;
    border-right: 2px solid #263f38;
}

.tabel-rekap td:first-child {
    border-left: 2px solid #263f38;
}

.tabel-rekap tbody tr:nth-child(even) td {
    background: #152722;
}

.tabel-rekap tbody tr:hover td {
    background: #1b342d;
}

.nomor-status {
    width: 50px;

    color: #78948b !important;

    font-weight: 900;
}

.jumlah-status {
    display: inline-flex;

    min-width: 30px;

    justify-content: center;

    color: #e3f5ee;

    font-size: 14px;
}

.status-badge {
    display: inline-flex;
    align-items: center;

    gap: 6px;

    padding: 6px 9px;

    border-radius: 999px;

    font-size: 9px;
    font-weight: 900;

    white-space: nowrap;

    border: 1px solid;
}

.status-dot {
    width: 7px;
    height: 7px;

    min-width: 7px;

    border-radius: 50%;
}

.status-green {
    background: #123c30;
    color: #54dca8;
    border-color: #28795e;
}

.status-green .status-dot {
    background: #34d399;
}

.status-yellow {
    background: #403617;
    color: #f4cd45;
    border-color: #7d6a21;
}

.status-yellow .status-dot {
    background: #facc15;
}

.status-purple {
    background: #332b4b;
    color: #c0aaff;
    border-color: #62518e;
}

.status-purple .status-dot {
    background: #a78bfa;
}

.status-red {
    background: #442525;
    color: #ff9696;
    border-color: #7e4444;
}

.status-red .status-dot {
    background: #f87171;
}

.status-default {
    background: #24332f;
    color: #a5bbb3;
    border-color: #3c554e;
}

.status-default .status-dot {
    background: #94a3a0;
}

.tabel-rekap tfoot th {
    padding: 14px;

    background: #18342c;

    color: #d8eee7;

    text-transform: none;

    font-size: 11px;

    border-top: 2px solid #41665b;
}

.total-footer {
    display: inline-flex;

    padding: 5px 10px;

    border-radius: 999px;

    background: #087c5a;

    color: #ffffff;

    border: 1px solid #31bb91;

    font-size: 11px;
    font-weight: 900;
}

.kosong {
    text-align: center !important;

    padding: 35px 20px !important;

    color: #7f9990 !important;
}

.empty-small-icon {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 auto 8px;

    border-radius: 12px;

    background: #1c352e;

    color: #4ed6a4;

    border: 2px solid #315a4e;

    font-size: 17px;
}


/* =========================================================
   GENDER
========================================================= */

.gender-content {
    padding: 23px;

    background:
        linear-gradient(
            180deg,
            #12221e,
            #101f1b
        );
}

.gender-item {
    margin-bottom: 25px;
}

.gender-item:last-of-type {
    margin-bottom: 22px;
}

.gender-info {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 10px;

    margin-bottom: 10px;

    color: #a5bdb5;

    font-size: 12px;
}

.gender-name {
    display: flex;
    align-items: center;

    gap: 8px;

    font-weight: 800;
}

.gender-symbol {
    width: 30px;
    height: 30px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    font-size: 15px;
    font-weight: 900;

    border: 2px solid;
}

.laki-symbol {
    background: #30274b;
    color: #b49eff;
    border-color: #5d4d8b;
}

.perempuan-symbol {
    background: #47283d;
    color: #fa94c1;
    border-color: #7e4664;
}

.gender-info strong {
    color: #e2f2ed;

    font-size: 13px;
}

.progress-track {
    width: 100%;

    height: 13px;

    background: #0b1714;

    border: 2px solid #314c44;

    border-radius: 999px;

    overflow: hidden;
}

.progress-fill {
    height: 100%;

    border-radius: 999px;
}

.laki-fill {
    background:
        linear-gradient(
            90deg,
            #7955d6,
            #a78bfa
        );

    box-shadow:
        0 0 10px rgba(139,92,246,.25);
}

.perempuan-fill {
    background:
        linear-gradient(
            90deg,
            #d9367c,
            #f472b6
        );

    box-shadow:
        0 0 10px rgba(236,72,153,.22);
}

.progress-meta {
    display: flex;

    justify-content: space-between;

    margin-top: 6px;

    color: #718b82;

    font-size: 9px;
}

.progress-meta strong {
    color: #b2c9c1;

    font-size: 10px;
}

.gender-total-box {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 10px;

    padding: 13px 14px;

    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            #17362d,
            #25331d
        );

    border: 2px solid #46644e;

    color: #9bb2aa;

    font-size: 10px;
}

.gender-total-box strong {
    color: #52dda7;

    font-size: 14px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1050px) {

    .statistik-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .rekap-two-column {
        grid-template-columns: 1fr;
    }

    .status-card,
    .gender-card {
        margin-bottom: 20px;
    }
}

@media (max-width: 700px) {

    .rekap-hero {
        align-items: flex-start;
        flex-direction: column;

        padding: 19px;
    }

    .btn-cetak {
        width: 100%;
    }

    .statistik-grid {
        grid-template-columns: 1fr;
    }

    .grafik-area {
        height: 245px;

        padding-left: 15px;
        padding-right: 15px;
    }

    .grafik-grid-lines {
        left: 15px;
        right: 15px;
    }

    .rekap-card-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 500px) {

    .rekap-page {
        padding: 2px 0 20px;
    }

    .hero-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;

        font-size: 21px;
    }

    .rekap-hero h2 {
        font-size: 19px;
    }

    .rekap-hero p {
        font-size: 11px;
    }

    .statistik-card {
        padding: 15px;
    }

    .statistik-data h2 {
        font-size: 27px;
    }

    .gender-content {
        padding: 18px;
    }
}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .main-sidebar,
    .main-header,
    .main-footer,
    .admin-sidebar,
    .admin-navbar,
    .btn-cetak {
        display: none !important;
    }

    .rekap-page {
        padding: 0;
    }

    .rekap-hero,
    .statistik-card,
    .rekap-card {
        box-shadow: none;
    }

    .rekap-hero {
        background: white !important;

        border: 1px solid #777;
    }

    .rekap-hero h2,
    .rekap-hero p,
    .hero-label {
        color: #000 !important;
    }

    .tabel-rekap th,
    .tabel-rekap td {
        color: #000 !important;

        background: white !important;

        border: 1px solid #777 !important;
    }

    .status-badge {
        color: #000 !important;

        background: white !important;
    }

    @page {
        size: landscape;
        margin: 1cm;
    }
}

</style>

@endsection