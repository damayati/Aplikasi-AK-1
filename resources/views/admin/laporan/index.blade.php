@extends('layouts.admin')

@section('title', 'Laporan Pendaftar AK/I')
@section('page_heading', 'Laporan Pendaftar')

@push('styles')
<style>
    /* =========================================================
       LAPORAN PENDAFTAR AK/I
       Tema: Emerald + Gold + Purple
    ========================================================= */

    .laporan-page {
        position: relative;
        padding: 4px 2px 30px;
    }

    .laporan-card {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(
                circle at 100% 0%,
                rgba(250, 204, 21, .12),
                transparent 27%
            ),
            radial-gradient(
                circle at 0% 100%,
                rgba(139, 92, 246, .08),
                transparent 28%
            ),
            linear-gradient(
                135deg,
                #ffffff 0%,
                #f7fffb 55%,
                #faf8ff 100%
            );
        border: 1px solid rgba(16, 84, 67, .18);
        border-radius: 20px;
        box-shadow:
            0 15px 40px rgba(6, 52, 40, .10),
            0 4px 12px rgba(6, 52, 40, .05);
        margin-bottom: 22px;
    }

    .laporan-card::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -80px;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(250, 204, 21, .08);
        pointer-events: none;
    }

    .laporan-card::after {
        content: "";
        position: absolute;
        bottom: -100px;
        left: -80px;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(16, 185, 129, .06);
        pointer-events: none;
    }

    /* =========================================================
       HEADER
    ========================================================= */

    .laporan-header {
        position: relative;
        z-index: 1;
        padding: 24px 26px;
        background:
            linear-gradient(
                135deg,
                #073f33 0%,
                #0b5b49 55%,
                #174f45 100%
            );
        color: white;
        border-bottom: 1px solid rgba(255,255,255,.12);
    }

    .laporan-header-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .laporan-title-area {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .laporan-icon {
        width: 54px;
        height: 54px;
        min-width: 54px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background:
            linear-gradient(
                145deg,
                #facc15,
                #fde68a
            );
        color: #174f45;
        font-size: 25px;
        box-shadow:
            0 8px 20px rgba(250,204,21,.18),
            inset 0 1px 0 rgba(255,255,255,.7);
    }

    .laporan-header h2 {
        margin: 0;
        color: #ffffff;
        font-size: 21px;
        font-weight: 850;
        letter-spacing: .15px;
    }

    .laporan-header p {
        margin: 7px 0 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.6;
    }

    .laporan-header-badge {
        flex-shrink: 0;
        padding: 9px 14px;
        border-radius: 999px;
        background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.16);
        color: #fde68a;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .4px;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
    }

    /* =========================================================
       FILTER
    ========================================================= */

    .laporan-filter {
        position: relative;
        z-index: 2;
        padding: 21px 24px;
        display: grid;
        grid-template-columns:
            minmax(150px, 1fr)
            minmax(150px, 1fr)
            minmax(180px, 1.1fr)
            minmax(160px, 1fr)
            auto;
        gap: 13px;
        align-items: end;
        background: rgba(255,255,255,.82);
        border-bottom: 1px solid rgba(16,84,67,.12);
    }

    .filter-group {
        min-width: 0;
    }

    .laporan-filter label {
        display: block;
        margin-bottom: 7px;
        color: #24483f;
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .laporan-filter input,
    .laporan-filter select {
        width: 100%;
        height: 42px;
        box-sizing: border-box;
        padding: 0 12px;
        border: 1px solid #d4e2dc;
        border-radius: 10px;
        outline: none;
        background: #ffffff;
        color: #25473f;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(15,65,53,.04);
        transition:
            border-color .18s ease,
            box-shadow .18s ease,
            background .18s ease;
    }

    .laporan-filter input:hover,
    .laporan-filter select:hover {
        border-color: #9ccfc0;
        background: #fbfffd;
    }

    .laporan-filter input:focus,
    .laporan-filter select:focus {
        border-color: #059669;
        box-shadow:
            0 0 0 3px rgba(16,185,129,.11),
            0 4px 10px rgba(15,65,53,.05);
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 42px;
    }

    .btn-laporan {
        height: 42px;
        padding: 0 15px;
        border-radius: 10px;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
        font-size: 12px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        transition:
            transform .18s ease,
            box-shadow .18s ease,
            background .18s ease;
    }

    .btn-laporan:hover {
        transform: translateY(-2px);
    }

    .btn-filter {
        background:
            linear-gradient(
                135deg,
                #047857,
                #059669
            );
        color: white;
        border-color: #047857;
        box-shadow: 0 6px 14px rgba(4,120,87,.18);
    }

    .btn-filter:hover {
        color: white;
        box-shadow: 0 9px 18px rgba(4,120,87,.25);
    }

    .btn-reset {
        background: #f1f5f3;
        color: #49645d;
        border-color: #d6e3de;
    }

    .btn-reset:hover {
        background: #e6eeeb;
        color: #214b41;
    }

    /* =========================================================
       SUMMARY
    ========================================================= */

    .laporan-summary {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px 22px 15px;
    }

    .summary-box {
        position: relative;
        overflow: hidden;
        flex: 1;
        min-width: 220px;
        padding: 19px 20px;
        border-radius: 15px;
        border: 1px solid #cde6dc;
        background:
            radial-gradient(
                circle at 100% 0%,
                rgba(250,204,21,.13),
                transparent 32%
            ),
            linear-gradient(
                135deg,
                #effbf5,
                #f8fffc
            );
        box-shadow:
            0 7px 18px rgba(6,78,59,.06);
    }

    .summary-box::after {
        content: "";
        position: absolute;
        right: 15px;
        bottom: -20px;
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: rgba(16,185,129,.06);
    }

    .summary-box span {
        position: relative;
        z-index: 1;
        color: #527069;
        font-size: 12px;
        font-weight: 700;
    }

    .summary-box strong {
        position: relative;
        z-index: 1;
        display: block;
        margin-top: 5px;
        color: #047857;
        font-size: 30px;
        font-weight: 900;
        line-height: 1.2;
    }

    /* =========================================================
       CETAK
    ========================================================= */

    .cetak-area {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: flex-end;
        padding: 0 22px 19px;
    }

    .btn-cetak {
        background:
            linear-gradient(
                135deg,
                #15803d,
                #16a34a
            );
        color: white;
        border-color: #15803d;
        box-shadow: 0 6px 15px rgba(21,128,61,.18);
    }

    .btn-cetak:hover {
        color: white;
        box-shadow: 0 9px 19px rgba(21,128,61,.25);
    }

    .btn-cetak::before {
        content: "▣";
        margin-right: 7px;
        font-size: 13px;
    }

    /* =========================================================
       TABLE HEADER AREA
    ========================================================= */

    .table-heading {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 22px;
        background:
            linear-gradient(
                90deg,
                rgba(16,185,129,.055),
                rgba(250,204,21,.055)
            );
        border-top: 1px solid #dceae4;
        border-bottom: 1px solid #dceae4;
    }

    .table-heading-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #214b41;
        font-size: 13px;
        font-weight: 900;
    }

    .table-heading-icon {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e4f7ee;
        color: #047857;
        font-size: 13px;
    }

    .table-heading-note {
        color: #71857f;
        font-size: 11px;
        font-weight: 600;
    }

    /* =========================================================
       TABLE
    ========================================================= */

    .table-wrapper {
        position: relative;
        z-index: 1;
        overflow-x: auto;
        width: 100%;
    }

    .laporan-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .laporan-table th {
        background:
            linear-gradient(
                180deg,
                #eefaf5 0%,
                #e5f5ee 100%
            );
        color: #214b41;
        font-size: 11px;
        font-weight: 900;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .35px;
        padding: 14px 13px;
        border-top: 1px solid #d4e6df;
        border-bottom: 1px solid #cfe2da;
        border-right: 1px solid #d8e8e2;
        white-space: nowrap;
    }

    .laporan-table th:first-child {
        border-left: 1px solid #d8e8e2;
    }

    .laporan-table td {
        padding: 13px;
        border-bottom: 1px solid #e0eae6;
        border-right: 1px solid #e0eae6;
        color: #334e47;
        font-size: 13px;
        line-height: 1.45;
        vertical-align: middle;
        background: rgba(255,255,255,.85);
    }

    .laporan-table td:first-child {
        border-left: 1px solid #e0eae6;
    }

    .laporan-table tbody tr:nth-child(even) td {
        background: rgba(247,252,249,.92);
    }

    .laporan-table tbody tr:hover td {
        background:
            linear-gradient(
                90deg,
                #f0fdf8,
                #fffdf3
            );
    }

    .laporan-table td:nth-child(1) {
        color: #64748b;
        font-weight: 900;
        text-align: center;
    }

    .laporan-table td:nth-child(2) {
        color: #047857;
        font-weight: 900;
    }

    .laporan-table td:nth-child(3) {
        color: #173c34;
        font-family: "Courier New", monospace;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .55px;
    }

    .laporan-table td:nth-child(4) {
        color: #183e35;
        font-size: 14px;
        font-weight: 800;
    }

    .laporan-table td:nth-child(5),
    .laporan-table td:nth-child(6) {
        color: #405c54;
        font-weight: 600;
    }

    .laporan-table td:nth-child(10) {
        color: #173c34;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================================================
       STATUS
    ========================================================= */

    .status-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 900;
        white-space: nowrap;
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
        color: #475569;
    }

    .status-label::before {
        content: "";
        width: 7px;
        height: 7px;
        min-width: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-terbit {
        background: #eafaf1;
        color: #047857;
        border-color: #bbf7d0;
    }

    .status-ditolak {
        background: #fff0f0;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .status-menunggu {
        background: #fff8df;
        color: #a16207;
        border-color: #fde68a;
    }

    /* PERBAIKAN */
    .laporan-table .status-label:not(
        .status-terbit
    ):not(
        .status-ditolak
    ):not(
        .status-menunggu
    ) {
        background: #f3edff;
        color: #6d28d9;
        border-color: #ddd6fe;
    }

    /* =========================================================
       EMPTY
    ========================================================= */

    .empty-laporan {
        text-align: center;
        padding: 55px 20px !important;
        color: #71857f !important;
        font-size: 13px !important;
        background: #fbfdfc !important;
    }

    .empty-laporan::before {
        content: "📊";
        display: block;
        width: 58px;
        height: 58px;
        margin: 0 auto 12px;
        padding-top: 13px;
        box-sizing: border-box;
        border-radius: 17px;
        background: linear-gradient(145deg,#e8f8f0,#fff8dc);
        border: 1px solid #d6e7df;
        font-size: 25px;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .pagination-wrapper {
        position: relative;
        z-index: 1;
        padding: 18px 22px;
        overflow-x: auto;
        background: rgba(248,252,250,.88);
        border-top: 1px solid #dfeae5;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 4px;
    }

    .pagination-wrapper svg {
        width: 17px;
        height: 17px;
    }

    .pagination-wrapper a,
    .pagination-wrapper span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        min-height: 36px;
        margin: 1px;
        padding: 0 10px;
        border: 1px solid #d5e3dd;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
    }

    .pagination-wrapper a {
        color: #17604f;
        background: white;
    }

    .pagination-wrapper a:hover {
        color: white;
        background: #047857;
        border-color: #047857;
    }

    .pagination-wrapper span {
        color: #7b8c87;
        background: #f5f8f7;
    }

    .pagination-wrapper span[aria-current="page"] {
        color: white;
        background:
            linear-gradient(
                135deg,
                #047857,
                #059669
            );
        border-color: #047857;
        box-shadow: 0 5px 12px rgba(4,120,87,.18);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {
        .laporan-filter {
            grid-template-columns: repeat(2, minmax(180px, 1fr));
        }

        .filter-actions {
            grid-column: span 2;
            justify-content: flex-start;
        }
    }

    @media (max-width: 700px) {
        .laporan-page {
            padding: 0 0 20px;
        }

        .laporan-card {
            border-radius: 15px;
        }

        .laporan-header {
            padding: 19px;
        }

        .laporan-header-inner {
            align-items: flex-start;
        }

        .laporan-header-badge {
            display: none;
        }

        .laporan-title-area {
            gap: 11px;
        }

        .laporan-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 13px;
            font-size: 20px;
        }

        .laporan-header h2 {
            font-size: 17px;
        }

        .laporan-header p {
            font-size: 12px;
        }

        .laporan-filter {
            grid-template-columns: 1fr;
            padding: 16px;
        }

        .filter-actions {
            grid-column: auto;
            width: 100%;
        }

        .filter-actions .btn-laporan {
            flex: 1;
        }

        .laporan-summary {
            padding: 16px;
        }

        .cetak-area {
            padding: 0 16px 16px;
        }

        .table-heading {
            align-items: flex-start;
            flex-direction: column;
            padding: 13px 16px;
        }

        .pagination-wrapper {
            padding: 15px;
        }
    }

    /* =========================================================
       PRINT
       Fungsi Cetak Laporan tetap sama
    ========================================================= */

    @media print {

        body {
            background: white !important;
        }

        .no-print,
        aside,
        nav,
        header,
        .admin-sidebar,
        .admin-navbar {
            display: none !important;
        }

        .laporan-page {
            padding: 0 !important;
        }

        .laporan-card {
            margin: 0;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: white !important;
        }

        .laporan-card::before,
        .laporan-card::after {
            display: none !important;
        }

        .laporan-header {
            background: white !important;
            color: black !important;
            border-bottom: 2px solid #000;
            text-align: center;
        }

        .laporan-header h2 {
            color: #000 !important;
        }

        .laporan-header p {
            color: #333 !important;
        }

        .laporan-icon,
        .laporan-header-badge {
            display: none !important;
        }

        .table-heading {
            display: none !important;
        }

        .laporan-table {
            min-width: 0 !important;
            width: 100% !important;
            font-size: 9px !important;
        }

        .laporan-table th,
        .laporan-table td {
            padding: 5px !important;
            font-size: 9px !important;
            color: #000 !important;
            background: white !important;
            border: 1px solid #999 !important;
        }

        .status-label {
            padding: 2px 4px !important;
            font-size: 8px !important;
            color: #000 !important;
            background: white !important;
            border: 1px solid #777 !important;
        }

        .status-label::before {
            display: none !important;
        }

        .table-wrapper {
            overflow: visible !important;
        }

        .pagination-wrapper {
            display: none !important;
        }

        @page {
            size: landscape;
            margin: 1cm;
        }
    }
</style>
@endpush

@section('content')

<div class="laporan-page">

    <div class="laporan-card">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="laporan-header">

            <div class="laporan-header-inner">

                <div class="laporan-title-area">

                    <div class="laporan-icon">
                        📊
                    </div>

                    <div>

                        <h2>
                            Laporan Data Pencari Kerja AK/I
                        </h2>

                        <p>
                            Rekapitulasi data masyarakat yang telah melakukan
                            pendaftaran Kartu Tanda Bukti Pendaftaran
                            Pencari Kerja (AK/I).
                        </p>

                    </div>

                </div>

                <div class="laporan-header-badge">
                    Laporan Pendaftaran
                </div>

            </div>

        </div>


        {{-- =====================================================
             FILTER LAPORAN
        ====================================================== --}}
        <form
            action="{{ route('admin.laporan.index') }}"
            method="GET"
            class="laporan-filter no-print"
        >

            <div class="filter-group">

                <label>
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    name="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                >

            </div>


            <div class="filter-group">

                <label>
                    Tanggal Selesai
                </label>

                <input
                    type="date"
                    name="tanggal_selesai"
                    value="{{ request('tanggal_selesai') }}"
                >

            </div>


            <div class="filter-group">

                <label>
                    Status Pendaftaran
                </label>

                <select name="status">

                    <option value="">
                        Semua Status
                    </option>

                    @foreach([
                        'MENUNGGU VERIFIKASI',
                        'PERLU PERBAIKAN',
                        'MENUNGGU PENERBITAN',
                        'AK/I TERBIT',
                        'DITOLAK'
                    ] as $status)

                        <option
                            value="{{ $status }}"
                            {{ request('status') == $status ? 'selected' : '' }}
                        >
                            {{ $status }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-group">

                <label>
                    Jenis Kelamin
                </label>

                <select name="jeniskelamin">

                    <option value="">
                        Semua
                    </option>

                    <option
                        value="Laki-laki"
                        {{ request('jeniskelamin') == 'Laki-laki' ? 'selected' : '' }}
                    >
                        Laki-laki
                    </option>

                    <option
                        value="Perempuan"
                        {{ request('jeniskelamin') == 'Perempuan' ? 'selected' : '' }}
                    >
                        Perempuan
                    </option>

                </select>

            </div>


            <div class="filter-actions">

                <button
                    type="submit"
                    class="btn-laporan btn-filter"
                >
                    Terapkan
                </button>

                <a
                    href="{{ route('admin.laporan.index') }}"
                    class="btn-laporan btn-reset"
                >
                    Reset
                </a>

            </div>

        </form>


        {{-- =====================================================
             RINGKASAN
        ====================================================== --}}
        <div class="laporan-summary">

            <div class="summary-box">

                <span>
                    Total Data Pendaftar
                </span>

                <strong>
                    {{ $totalPendaftar }}
                </strong>

            </div>

        </div>


        {{-- =====================================================
             TOMBOL CETAK
        ====================================================== --}}
        <div class="cetak-area no-print">

            <button
                type="button"
                onclick="window.print()"
                class="btn-laporan btn-cetak"
            >
                Cetak Laporan
            </button>

        </div>


        {{-- =====================================================
             JUDUL TABEL
        ====================================================== --}}
        <div class="table-heading">

            <div class="table-heading-title">

                <div class="table-heading-icon">
                    ✓
                </div>

                <span>
                    Data Pendaftar
                </span>

            </div>

            <div class="table-heading-note">
                Informasi pendaftar berdasarkan filter yang dipilih
            </div>

        </div>


        {{-- =====================================================
             TABEL DATA
        ====================================================== --}}
        <div class="table-wrapper">

            <table class="laporan-table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nomor Pendaftaran</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Agama</th>
                        <th>Pendidikan</th>
                        <th>Jurusan</th>
                        <th>Keahlian</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($pendaftar as $index => $item)

                        <tr>

                            <td>
                                {{ $pendaftar->firstItem() + $index }}
                            </td>


                            <td>
                                {{ $item->nomorpendaftaran ?? '-' }}
                            </td>


                            <td>
                                {{ $item->nik ?? '-' }}
                            </td>


                            <td>
                                {{ $item->namalengkap ?? '-' }}
                            </td>


                            <td>
                                {{ $item->jeniskelamin ?? '-' }}
                            </td>


                            <td>
                                {{ $item->agama ?? '-' }}
                            </td>


                            <td>

                                @forelse($item->pendidikan as $edu)

                                    {{ $edu->pendidikan->nama ?? '-' }}

                                    @if(!$loop->last)
                                        <br>
                                    @endif

                                @empty

                                    -

                                @endforelse

                            </td>


                            <td>

                                @forelse($item->pendidikan as $edu)

                                    {{ $edu->jurusan->nama ?? '-' }}

                                    @if(!$loop->last)
                                        <br>
                                    @endif

                                @empty

                                    -

                                @endforelse

                            </td>


                            <td>

                                @forelse($item->keahlian as $skill)

                                    {{ $skill->namakeahlian ?? $skill->keahlian->nama ?? '-' }}

                                    @if(!$loop->last)
                                        <br>
                                    @endif

                                @empty

                                    -

                                @endforelse

                            </td>


                            <td>

                                {{ $item->created_at
                                    ? $item->created_at->format('d-m-Y')
                                    : '-' }}

                            </td>


                            <td>

                                @php

                                    $statusClass = match($item->status) {

                                        'AK/I TERBIT'
                                            => 'status-terbit',

                                        'DITOLAK'
                                            => 'status-ditolak',

                                        'MENUNGGU VERIFIKASI',
                                        'MENUNGGU PENERBITAN'
                                            => 'status-menunggu',

                                        default
                                            => '',

                                    };

                                @endphp


                                <span
                                    class="status-label {{ $statusClass }}"
                                >
                                    {{ $item->status ?? '-' }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="11"
                                class="empty-laporan"
                            >
                                Belum ada data pendaftar yang sesuai
                                dengan filter.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}
        <div class="pagination-wrapper no-print">

            {{ $pendaftar->links() }}

        </div>

    </div>

</div>

@endsection