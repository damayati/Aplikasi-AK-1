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

    $totalEnamBulan = array_sum($dataPendaftaran ?: []);
@endphp


<div class="rekap-page">


    {{-- =====================================================
         HEADER HALAMAN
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
         KARTU STATISTIK
    ====================================================== --}}
    <div class="statistik-grid">


        {{-- TOTAL PENDAFTAR --}}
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

                <p>
                    Total Pendaftar
                </p>

                <h2>
                    {{ $totalPendaftar }}
                </h2>

                <small>
                    Seluruh data pendaftar
                </small>

            </div>

        </div>



        {{-- AK/I TERBIT --}}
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

                <p>
                    AK/I Terbit
                </p>

                <h2>
                    {{ $totalAki }}
                </h2>

                <small>
                    Jumlah AK/I diterbitkan
                </small>

            </div>

        </div>



        {{-- LAKI-LAKI --}}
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

                <p>
                    Laki-laki
                </p>

                <h2>
                    {{ $lakiLaki }}
                </h2>

                <small>
                    Pendaftar laki-laki
                </small>

            </div>

        </div>



        {{-- PEREMPUAN --}}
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

                <p>
                    Perempuan
                </p>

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
         GRAFIK PENDAFTARAN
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
                            {{ $labelsBulan[$index] ?? '-' }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>

    </div>



    {{-- =====================================================
         REKAP BAWAH
    ====================================================== --}}
    <div class="rekap-two-column">


        {{-- =================================================
             STATUS
        ================================================== --}}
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

                                <td
                                    colspan="3"
                                    class="kosong"
                                >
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



        {{-- =================================================
             JENIS KELAMIN
        ================================================== --}}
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


                {{-- LAKI-LAKI --}}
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



    {{-- =====================================================
         =====================================================
         LAPORAN CETAK KHUSUS
         =====================================================
    ====================================================== --}}

    <div class="print-report">


        {{-- KOP --}}
        <div class="print-header">

            <div class="print-system-name">
                SISTEM INFORMASI AK/I
            </div>

            <h1>
                LAPORAN REKAPITULASI PENDAFTAR PENCARI KERJA
            </h1>

            <p>
                Dinas Tenaga Kerja dan Transmigrasi Aceh Tamiang
            </p>

            <div class="print-line"></div>

        </div>



        {{-- INFORMASI --}}
        <div class="print-information">


            <div class="print-info-box">

                <span class="print-info-label">
                    JENIS LAPORAN
                </span>

                <strong>
                    Rekap & Statistik Pendaftaran
                </strong>

            </div>


            <div class="print-info-box">

                <span class="print-info-label">
                    PERIODE DATA
                </span>

                <strong>
                    6 Bulan Terakhir
                </strong>

            </div>


            <div class="print-info-box">

                <span class="print-info-label">
                    TANGGAL CETAK
                </span>

                <strong>
                    {{ now()->format('d-m-Y H:i') }}
                </strong>

            </div>

        </div>



        {{-- RINGKASAN ANGKA --}}
        <div class="print-summary-grid">


            <div class="print-summary-card">

                <span>
                    TOTAL PENDAFTAR
                </span>

                <strong>
                    {{ $totalPendaftar }}
                </strong>

                <small>
                    Seluruh data pendaftar
                </small>

            </div>


            <div class="print-summary-card">

                <span>
                    AK/I TERBIT
                </span>

                <strong>
                    {{ $totalAki }}
                </strong>

                <small>
                    AK/I diterbitkan
                </small>

            </div>


            <div class="print-summary-card">

                <span>
                    LAKI-LAKI
                </span>

                <strong>
                    {{ $lakiLaki }}
                </strong>

                <small>
                    {{ $persenLaki }}% dari total
                </small>

            </div>


            <div class="print-summary-card">

                <span>
                    PEREMPUAN
                </span>

                <strong>
                    {{ $perempuan }}
                </strong>

                <small>
                    {{ $persenPerempuan }}% dari total
                </small>

            </div>

        </div>



        {{-- =================================================
             A. REKAP 6 BULAN
        ================================================== --}}
        <div class="print-section">

            <div class="print-section-title">
                A. REKAPITULASI PENDAFTARAN 6 BULAN TERAKHIR
            </div>


            <table class="print-table">

                <thead>

                    <tr>

                        <th class="bulan-no">
                            NO.
                        </th>

                        @foreach ($labelsBulan as $label)

                            <th>
                                {{ $label }}
                            </th>

                        @endforeach

                        <th>
                            TOTAL
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <tr>

                        <td>
                            1
                        </td>

                        @foreach ($dataPendaftaran as $jumlah)

                            <td>
                                {{ $jumlah }}
                            </td>

                        @endforeach

                        <td class="print-total-cell">
                            {{ $totalEnamBulan }}
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>



        {{-- =================================================
             STATUS + GENDER
        ================================================== --}}
        <div class="print-two-column">


            {{-- STATUS --}}
            <div class="print-section">

                <div class="print-section-title">
                    B. REKAPITULASI BERDASARKAN STATUS PENDAFTARAN
                </div>


                <table class="print-table status-print-table">

                    <thead>

                        <tr>

                            <th class="col-no">
                                NO.
                            </th>

                            <th>
                                STATUS PENDAFTARAN
                            </th>

                            <th>
                                JUMLAH
                            </th>

                            <th>
                                %
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($rekapStatus as $status => $total)

                            @php

                                $persenStatus = $totalPendaftar
                                    ? round(($total / $totalPendaftar) * 100, 1)
                                    : 0;

                            @endphp


                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="print-status-name">
                                    {{ $status ?: 'Belum memiliki status' }}
                                </td>

                                <td>
                                    {{ $total }}
                                </td>

                                <td>
                                    {{ $persenStatus }}%
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4">
                                    Belum ada data pendaftaran.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>


                    <tfoot>

                        <tr>

                            <th colspan="2">
                                TOTAL
                            </th>

                            <th>
                                {{ $totalPendaftar }}
                            </th>

                            <th>
                                100%
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>



            {{-- JENIS KELAMIN --}}
            <div class="print-section">

                <div class="print-section-title">
                    C. REKAPITULASI BERDASARKAN JENIS KELAMIN
                </div>


                <table class="print-table gender-print-table">

                    <thead>

                        <tr>

                            <th class="col-no">
                                NO.
                            </th>

                            <th>
                                JENIS KELAMIN
                            </th>

                            <th>
                                JUMLAH
                            </th>

                            <th>
                                %
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <tr>

                            <td>
                                1
                            </td>

                            <td class="print-status-name">
                                Laki-laki
                            </td>

                            <td>
                                {{ $lakiLaki }}
                            </td>

                            <td>
                                {{ $persenLaki }}%
                            </td>

                        </tr>


                        <tr>

                            <td>
                                2
                            </td>

                            <td class="print-status-name">
                                Perempuan
                            </td>

                            <td>
                                {{ $perempuan }}
                            </td>

                            <td>
                                {{ $persenPerempuan }}%
                            </td>

                        </tr>

                    </tbody>


                    <tfoot>

                        <tr>

                            <th colspan="2">
                                TOTAL
                            </th>

                            <th>
                                {{ $totalGender }}
                            </th>

                            <th>
                                100%
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>



        {{-- =================================================
             D. RINGKASAN
        ================================================== --}}
        <div class="print-section summary-print-section">

            <div class="print-section-title">
                D. RINGKASAN
            </div>


            <div class="print-summary-text">

                Berdasarkan data yang tercatat pada
                <strong>Sistem Informasi AK/I</strong>,
                terdapat <strong>{{ $totalPendaftar }}</strong>
                orang pencari kerja yang terdaftar.

                Dari jumlah tersebut, sebanyak
                <strong>{{ $totalAki }}</strong>
                AK/I telah diterbitkan.

                Berdasarkan jenis kelamin, terdapat
                <strong>{{ $lakiLaki }}</strong>
                pendaftar laki-laki dan
                <strong>{{ $perempuan }}</strong>
                pendaftar perempuan.

            </div>

        </div>



        {{-- FOOTER --}}
        <div class="print-footer">

            <span>
                Sistem Informasi AK/I
            </span>

            <span>
                Dicetak pada {{ now()->format('d-m-Y H:i') }}
            </span>

        </div>


    </div>

</div>



<style>

/* =========================================================
   DASAR
========================================================= */

.rekap-page {
    width: 100%;
    padding: 5px 2px 35px;

    color: #e4f1ec;
}

.rekap-page * {
    box-sizing: border-box;
}


/* =========================================================
   HEADER
========================================================= */

.rekap-hero {
    position: relative;
    overflow: hidden;

    width: 100%;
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

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 15px;

    width: 100%;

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
    align-items: center;
    justify-content: space-between;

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
   CARD
========================================================= */

.rekap-card {
    position: relative;
    overflow: hidden;

    width: 100%;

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

    align-items: center;
    justify-content: space-between;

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

    align-items: stretch;
    justify-content: space-around;

    gap: 15px;

    border-bottom: 2px solid #46685f;
}

.grafik-item {
    flex: 1;

    display: flex;

    min-width: 0;

    flex-direction: column;

    align-items: center;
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
    margin-top: 9px;
    margin-bottom: 6px;

    color: #8ca79e;

    font-size: 10px;
    font-weight: 700;

    white-space: nowrap;
}


/* =========================================================
   DUA KOLOM HALAMAN
========================================================= */

.rekap-two-column {
    display: grid;

    grid-template-columns:
        minmax(0, 1.15fr)
        minmax(0, .85fr);

    gap: 20px;

    width: 100%;
}

.status-card,
.gender-card {
    margin-bottom: 0;
}


/* =========================================================
   TABEL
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
}

.tabel-rekap th {
    padding: 13px 14px;

    background: #1a322c;

    color: #b5cec5;

    font-size: 10px;
    font-weight: 900;

    text-transform: uppercase;

    text-align: left;

    border-bottom: 2px solid #41665b;
}

.tabel-rekap td {
    padding: 14px;

    color: #9eb7ae;

    font-size: 12px;

    background: #12221e;

    border-bottom: 2px solid #263f38;
}

.tabel-rekap tbody tr:nth-child(even) td {
    background: #152722;
}

.nomor-status {
    width: 50px;

    color: #78948b !important;

    font-weight: 900;
}

.jumlah-status {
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
}

.total-footer {
    display: inline-flex;

    padding: 5px 10px;

    border-radius: 999px;

    background: #087c5a;

    color: white;

    font-size: 11px;
    font-weight: 900;
}

.kosong {
    padding: 35px !important;

    text-align: center !important;

    color: #7f9990 !important;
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
}

.perempuan-fill {
    background:
        linear-gradient(
            90deg,
            #d9367c,
            #f472b6
        );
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
   LAPORAN CETAK - NORMALNYA DISEMBUNYIKAN
========================================================= */

.print-report {
    display: none;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1050px) {

    .statistik-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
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

    .rekap-card-heading {
        align-items: flex-start;

        flex-direction: column;
    }

    .grafik-area {
        height: 245px;
    }
}


@media (max-width: 500px) {

    .rekap-page {
        padding: 2px 0 20px;
    }

    .statistik-data h2 {
        font-size: 27px;
    }

    .gender-content {
        padding: 18px;
    }
}


/* =========================================================
   =========================================================
   PRINT A4 LANDSCAPE
   =========================================================
========================================================= */

@media print {

    @page {
        size: A4 landscape;

        margin:
            7mm
            8mm
            7mm
            8mm;
    }


    /*
     * SEMBUNYIKAN SEMUA HALAMAN DASHBOARD
     */
    body * {
        visibility: hidden !important;
    }


    /*
     * HANYA LAPORAN YANG TERLIHAT
     */
    .print-report,
    .print-report * {
        visibility: visible !important;
    }


    /*
     * LAPORAN BENAR-BENAR MEMAKAI
     * AREA KERTAS
     */
    .print-report {

        display: block !important;

        position: fixed !important;

        top: 0 !important;
        left: 0 !important;

        width: 100% !important;

        margin: 0 !important;

        padding: 0 !important;

        background: #ffffff !important;

        color: #000000 !important;

        font-family:
            Arial,
            Helvetica,
            sans-serif !important;

        font-size: 8px !important;

        line-height: 1.25 !important;

        box-sizing: border-box !important;

        z-index: 999999 !important;
    }


    .print-report * {
        box-sizing: border-box !important;
    }


    /*
     * HILANGKAN CONTAINER ADMIN
     */
    .rekap-page {
        position: static !important;

        width: 100% !important;

        margin: 0 !important;

        padding: 0 !important;
    }


    /* =====================================================
       KOP
    ====================================================== */

    .print-header {

        width: 100% !important;

        margin: 0 0 6px !important;

        padding: 0 !important;

        text-align: center !important;

        color: #000000 !important;
    }


    .print-system-name {

        margin-bottom: 2px !important;

        color: #000000 !important;

        font-size: 8px !important;

        font-weight: 700 !important;

        letter-spacing: 1px !important;
    }


    .print-header h1 {

        margin: 0 0 2px !important;

        color: #000000 !important;

        font-size: 15px !important;

        line-height: 1.1 !important;

        font-weight: 800 !important;
    }


    .print-header p {

        margin: 0 !important;

        color: #000000 !important;

        font-size: 8px !important;
    }


    .print-line {

        width: 100% !important;

        height: 2px !important;

        margin-top: 5px !important;

        background: #000000 !important;
    }


    /* =====================================================
       INFORMASI
    ====================================================== */

    .print-information {

        display: grid !important;

        grid-template-columns:
            1.2fr
            1fr
            1fr !important;

        gap: 5px !important;

        width: 100% !important;

        margin-bottom: 5px !important;
    }


    .print-info-box {

        min-height: 34px !important;

        padding: 5px 7px !important;

        display: flex !important;

        flex-direction: column !important;

        justify-content: center !important;

        border: 1px solid #555555 !important;

        background: #f7f7f7 !important;

        color: #000000 !important;
    }


    .print-info-label {

        margin-bottom: 2px !important;

        color: #333333 !important;

        font-size: 6px !important;

        font-weight: 700 !important;

        letter-spacing: .3px !important;
    }


    .print-info-box strong {

        color: #000000 !important;

        font-size: 7.5px !important;

        font-weight: 700 !important;
    }


    /* =====================================================
       RINGKASAN ANGKA
    ====================================================== */

    .print-summary-grid {

        display: grid !important;

        grid-template-columns:
            repeat(4, minmax(0, 1fr)) !important;

        gap: 5px !important;

        width: 100% !important;

        margin-bottom: 6px !important;
    }


    .print-summary-card {

        min-height: 50px !important;

        padding: 6px 8px !important;

        border: 1px solid #555555 !important;

        background: #ffffff !important;

        color: #000000 !important;
    }


    .print-summary-card span {

        display: block !important;

        margin-bottom: 2px !important;

        color: #333333 !important;

        font-size: 6px !important;

        font-weight: 700 !important;
    }


    .print-summary-card strong {

        display: block !important;

        margin-bottom: 2px !important;

        color: #000000 !important;

        font-size: 16px !important;

        line-height: 1 !important;

        font-weight: 800 !important;
    }


    .print-summary-card small {

        color: #444444 !important;

        font-size: 6px !important;
    }


    /* =====================================================
       SECTION
    ====================================================== */

    .print-section {

        width: 100% !important;

        margin: 0 0 5px !important;

        padding: 0 !important;

        page-break-inside: avoid !important;

        break-inside: avoid !important;
    }


    .print-section-title {

        width: 100% !important;

        margin: 0 0 2px !important;

        padding: 4px 6px !important;

        border: 1px solid #555555 !important;

        background: #e9e9e9 !important;

        color: #000000 !important;

        font-size: 7.5px !important;

        line-height: 1.1 !important;

        font-weight: 800 !important;
    }


    /* =====================================================
       TABEL CETAK
    ====================================================== */

    .print-table {

        width: 100% !important;

        max-width: 100% !important;

        margin: 0 !important;

        padding: 0 !important;

        border-collapse: collapse !important;

        table-layout: fixed !important;

        page-break-inside: avoid !important;

        break-inside: avoid !important;
    }


    .print-table th,
    .print-table td {

        padding: 3.5px 5px !important;

        border: 1px solid #555555 !important;

        background: #ffffff !important;

        color: #000000 !important;

        font-size: 7px !important;

        line-height: 1.15 !important;

        text-align: center !important;

        vertical-align: middle !important;

        overflow-wrap: anywhere !important;
    }


    .print-table th {

        background: #eeeeee !important;

        font-weight: 800 !important;
    }


    .print-table tfoot th {

        background: #e3e3e3 !important;

        font-weight: 800 !important;
    }


    .print-total-cell {

        font-weight: 800 !important;
    }


    /* =====================================================
       REKAP 6 BULAN
    ====================================================== */

    .print-table:not(.status-print-table):not(.gender-print-table)
    th,
    .print-table:not(.status-print-table):not(.gender-print-table)
    td {

        height: 22px !important;
    }


    .bulan-no {

        width: 8% !important;
    }


    /* =====================================================
       STATUS + GENDER BERDAMPINGAN
    ====================================================== */

    .print-two-column {

        display: grid !important;

        grid-template-columns:
            1.35fr
            .85fr !important;

        gap: 7px !important;

        width: 100% !important;

        align-items: start !important;
    }


    .print-two-column .print-section {

        min-width: 0 !important;

        margin-bottom: 0 !important;
    }


    /* =====================================================
       TABEL STATUS
    ====================================================== */

    .status-print-table th:first-child,
    .status-print-table td:first-child {

        width: 9% !important;
    }


    .status-print-table th:nth-child(2),
    .status-print-table td:nth-child(2) {

        width: 57% !important;

        text-align: left !important;
    }


    .status-print-table th:nth-child(3),
    .status-print-table td:nth-child(3) {

        width: 17% !important;
    }


    .status-print-table th:nth-child(4),
    .status-print-table td:nth-child(4) {

        width: 17% !important;
    }


    /* =====================================================
       TABEL JENIS KELAMIN
    ====================================================== */

    .gender-print-table th:first-child,
    .gender-print-table td:first-child {

        width: 13% !important;
    }


    .gender-print-table th:nth-child(2),
    .gender-print-table td:nth-child(2) {

        width: 47% !important;

        text-align: left !important;
    }


    .gender-print-table th:nth-child(3),
    .gender-print-table td:nth-child(3) {

        width: 20% !important;
    }


    .gender-print-table th:nth-child(4),
    .gender-print-table td:nth-child(4) {

        width: 20% !important;
    }


    .print-status-name {

        text-align: left !important;

        font-weight: 700 !important;
    }


    .col-no {

        width: 9% !important;
    }


    /* =====================================================
       RINGKASAN
    ====================================================== */

    .summary-print-section {

        margin-top: 1px !important;

        margin-bottom: 3px !important;
    }


    .print-summary-text {

        width: 100% !important;

        min-height: 34px !important;

        padding: 6px 8px !important;

        border: 1px solid #555555 !important;

        background: #fafafa !important;

        color: #000000 !important;

        font-size: 7px !important;

        line-height: 1.35 !important;

        text-align: justify !important;
    }


    .print-summary-text strong {

        color: #000000 !important;

        font-weight: 800 !important;
    }


    /* =====================================================
       FOOTER
    ====================================================== */

    .print-footer {

        width: 100% !important;

        display: flex !important;

        justify-content: space-between !important;

        align-items: center !important;

        margin-top: 4px !important;

        padding-top: 4px !important;

        border-top: 1px solid #777777 !important;

        color: #333333 !important;

        font-size: 6px !important;
    }


    /* =====================================================
       PAKSA WARNA CETAK
    ====================================================== */

    * {

        -webkit-print-color-adjust: exact !important;

        print-color-adjust: exact !important;
    }

}

</style>

@endsection