@extends('layouts.admin')

@section('title', 'Data Pendaftar - AK/I')
@section('page_heading', 'Data Pendaftar')

@push('styles')
<style>
    /* =========================================================
       HALAMAN SEMUA PENDAFTAR
       Tema mengikuti dashboard:
       Emerald + Gold + Purple
    ========================================================= */

    .pendaftar-page {
        position: relative;
        padding: 4px 2px 30px;
    }

    /* =========================================================
       KARTU UTAMA
    ========================================================= */

    .pendaftar-card {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(
                circle at 100% 0%,
                rgba(250, 204, 21, .13),
                transparent 28%
            ),
            radial-gradient(
                circle at 0% 100%,
                rgba(139, 92, 246, .10),
                transparent 28%
            ),
            linear-gradient(
                135deg,
                #ffffff 0%,
                #f7fffb 52%,
                #f8f7ff 100%
            );
        border: 1px solid rgba(16, 84, 67, .18);
        border-radius: 20px;
        box-shadow:
            0 15px 40px rgba(6, 52, 40, .10),
            0 4px 12px rgba(6, 52, 40, .06);
        margin-bottom: 25px;
    }

    .pendaftar-card::before {
        content: "";
        position: absolute;
        top: -90px;
        right: -70px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(250, 204, 21, .09);
        pointer-events: none;
    }

    .pendaftar-card::after {
        content: "";
        position: absolute;
        bottom: -100px;
        left: -80px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(16, 185, 129, .07);
        pointer-events: none;
    }

    /* =========================================================
       HEADER
    ========================================================= */

    .pendaftar-card-header {
        position: relative;
        z-index: 1;
        padding: 25px 26px;
        background:
            linear-gradient(
                135deg,
                #073f33 0%,
                #0b5b49 52%,
                #174f45 100%
            );
        border-bottom: 1px solid rgba(255,255,255,.12);
        color: white;
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .header-icon {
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
        font-weight: 900;
        box-shadow:
            0 8px 20px rgba(250, 204, 21, .20),
            inset 0 1px 0 rgba(255,255,255,.6);
    }

    .pendaftar-card-header h2 {
        margin: 0;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: .2px;
        color: #ffffff;
    }

    .pendaftar-card-header p {
        margin: 7px 0 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.65;
    }

    .header-badge {
        flex-shrink: 0;
        padding: 9px 14px;
        border-radius: 999px;
        background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.16);
        color: #fde68a;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
    }

    /* =========================================================
       FILTER
    ========================================================= */

    .filters-section {
        position: relative;
        z-index: 2;
        padding: 20px 24px;
        background: rgba(255,255,255,.72);
        border-bottom: 1px solid rgba(16, 84, 67, .12);
    }

    .filter-title {
        margin-bottom: 12px;
        color: #173c34;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .filter-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 8px 14px;
        border-radius: 11px;
        border: 1px solid #dce7e2;
        text-decoration: none;
        color: #38554d;
        font-size: 12px;
        font-weight: 800;
        background: #ffffff;
        box-shadow: 0 3px 8px rgba(15, 65, 53, .05);
        transition:
            transform .18s ease,
            box-shadow .18s ease,
            color .18s ease,
            background .18s ease;
    }

    .filter-btn::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #94a3b8;
    }

    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(15, 65, 53, .10);
    }

    .filter-btn.active {
        color: white;
        border-color: transparent;
        box-shadow: 0 8px 18px rgba(6, 78, 59, .18);
    }

    .filter-btn.active::before {
        background: currentColor;
        box-shadow: 0 0 0 3px rgba(255,255,255,.18);
    }

    .filter-btn:nth-child(1).active {
        background: linear-gradient(135deg, #047857, #059669);
    }

    .filter-btn:nth-child(2).active {
        background: linear-gradient(135deg, #d97706, #f59e0b);
    }

    .filter-btn:nth-child(3).active {
        background: linear-gradient(135deg, #7c3aed, #8b5cf6);
    }

    .filter-btn:nth-child(4).active {
        background: linear-gradient(135deg, #ea580c, #f97316);
    }

    .filter-btn:nth-child(5).active {
        background: linear-gradient(135deg, #059669, #10b981);
    }

    .filter-btn:nth-child(6).active {
        background: linear-gradient(135deg, #dc2626, #ef4444);
    }

    /* =========================================================
       INFO BAR
    ========================================================= */

    .table-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 22px;
        background:
            linear-gradient(
                90deg,
                rgba(16,185,129,.055),
                rgba(250,204,21,.055)
            );
        border-bottom: 1px solid rgba(16, 84, 67, .10);
    }

    .table-info-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #174f45;
        font-size: 13px;
        font-weight: 800;
    }

    .table-info-icon {
        width: 29px;
        height: 29px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e5f8ef;
        color: #047857;
        font-size: 13px;
        font-weight: 900;
    }

    .table-info-count {
        padding: 6px 10px;
        border-radius: 999px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #047857;
        font-size: 11px;
        font-weight: 800;
    }

    /* =========================================================
       TABEL
    ========================================================= */

    .pendaftar-table-wrapper {
        width: 100%;
        overflow-x: auto;
        padding: 0;
    }

    .pendaftar-table {
        width: 100%;
        min-width: 980px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .pendaftar-table th {
        background:
            linear-gradient(
                180deg,
                #eefaf5 0%,
                #e6f5ef 100%
            );
        color: #214b41;
        font-size: 11px;
        font-weight: 900;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 14px 15px;
        border-top: 1px solid #d5e7df;
        border-bottom: 1px solid #cfe2da;
        border-right: 1px solid #d8e9e2;
        white-space: nowrap;
    }

    .pendaftar-table th:first-child {
        border-left: 1px solid #d8e9e2;
    }

    .pendaftar-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #e2ebe7;
        border-right: 1px solid #e2ebe7;
        font-size: 13px;
        color: #334e47;
        vertical-align: middle;
        white-space: nowrap;
        background: rgba(255,255,255,.82);
    }

    .pendaftar-table td:first-child {
        border-left: 1px solid #e2ebe7;
    }

    .pendaftar-table tbody tr:nth-child(even) td {
        background: rgba(247, 252, 249, .92);
    }

    .pendaftar-table tbody tr {
        transition: transform .15s ease;
    }

    .pendaftar-table tbody tr:hover td {
        background:
            linear-gradient(
                90deg,
                #f0fdf8,
                #fffdf3
            );
    }

    /* =========================================================
       ISI TABEL
    ========================================================= */

    .number {
        width: 55px;
        color: #64748b !important;
        font-weight: 900;
        text-align: center;
    }

    .registration {
        color: #047857 !important;
        font-weight: 900;
        letter-spacing: .2px;
    }

    .name-cell {
        color: #183e35 !important;
        font-weight: 800;
        font-size: 14px !important;
    }

    /* NIK dibuat lebih besar dan tegas */
    .nik {
        color: #173c34 !important;
        font-family: "Courier New", monospace;
        font-size: 14px !important;
        font-weight: 700 !important;
        letter-spacing: .7px;
        line-height: 1.5;
    }

    /* Tanggal dibuat lebih besar dan tegas */
    .date-cell {
        color: #173c34 !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        line-height: 1.5;
    }

    /* =========================================================
       STATUS
    ========================================================= */

    .status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .15px;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .status::before {
        content: "";
        width: 7px;
        height: 7px;
        min-width: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-menunggu {
        background: #fff8df;
        color: #a16207;
        border-color: #fde68a;
    }

    .status-perbaikan {
        background: #f3edff;
        color: #6d28d9;
        border-color: #ddd6fe;
    }

    .status-penerbitan {
        background: #fff1e8;
        color: #c2410c;
        border-color: #fed7aa;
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

    .status-default {
        background: #f1f5f9;
        color: #475569;
        border-color: #e2e8f0;
    }

    /* =========================================================
       TOMBOL LIHAT
    ========================================================= */

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 68px;
        padding: 8px 12px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 900;
        border: 1px solid #047857;
        cursor: pointer;
        background:
            linear-gradient(
                135deg,
                #047857,
                #059669
            );
        color: white;
        box-shadow: 0 5px 12px rgba(4,120,87,.18);
        transition:
            transform .18s ease,
            box-shadow .18s ease,
            background .18s ease;
    }

    .btn-detail::before {
        content: "→";
        font-size: 13px;
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        background:
            linear-gradient(
                135deg,
                #065f46,
                #047857
            );
        color: white;
        box-shadow: 0 8px 17px rgba(4,120,87,.25);
    }

    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .empty {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 65px 20px;
        color: #557069;
    }

    .empty-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        background:
            linear-gradient(
                145deg,
                #e7f8f0,
                #fff8dc
            );
        border: 1px solid #d5e8df;
        color: #047857;
        font-size: 30px;
        box-shadow: 0 8px 20px rgba(6,78,59,.08);
    }

    .empty strong {
        display: block;
        color: #214b41;
        font-size: 16px;
    }

    .empty p {
        max-width: 520px;
        margin: 9px auto 0;
        font-size: 13px;
        line-height: 1.7;
        color: #71857f;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .pagination-wrapper {
        padding: 19px 22px;
        background: rgba(248,252,250,.86);
        border-top: 1px solid #dfeae5;
        overflow-x: auto;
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
        transition: .18s ease;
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
        background: linear-gradient(135deg, #047857, #059669);
        border-color: #047857;
        box-shadow: 0 5px 12px rgba(4,120,87,.18);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 900px) {
        .header-content {
            align-items: flex-start;
        }

        .header-badge {
            display: none;
        }

        .pendaftar-card-header {
            padding: 21px;
        }

        .filters-section {
            padding: 17px;
        }

        .table-info {
            padding: 13px 17px;
        }
    }

    @media (max-width: 600px) {
        .pendaftar-page {
            padding: 0 0 20px;
        }

        .pendaftar-card {
            border-radius: 15px;
        }

        .pendaftar-card-header {
            padding: 18px;
        }

        .header-left {
            gap: 11px;
        }

        .header-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 13px;
            font-size: 20px;
        }

        .pendaftar-card-header h2 {
            font-size: 17px;
        }

        .pendaftar-card-header p {
            font-size: 12px;
        }

        .filters-section {
            padding: 15px;
        }

        .filter-btn {
            flex: 1 1 calc(50% - 5px);
            min-width: 145px;
            padding: 8px 10px;
            font-size: 11px;
        }

        .table-info {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination-wrapper {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')

<div class="pendaftar-page">

    <section class="pendaftar-card">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="pendaftar-card-header">

            <div class="header-content">

                <div class="header-left">

                    <div class="header-icon">
                        📋
                    </div>

                    <div>
                        <h2>Daftar Pendaftar AK/I</h2>

                        <p>
                            Daftar seluruh masyarakat yang telah melakukan
                            pendaftaran Kartu Tanda Bukti Pendaftaran
                            Pencari Kerja (AK/I).
                        </p>
                    </div>

                </div>

                <div class="header-badge">
                    Data Pendaftaran
                </div>

            </div>

        </div>


        {{-- =====================================================
             FILTER
        ====================================================== --}}
        <div class="filters-section">

            <div class="filter-title">
                Filter Status Pendaftar
            </div>

            <div class="filters">

                <a
                    href="{{ route('admin.pendaftar.index') }}"
                    class="filter-btn {{ request()->routeIs('admin.pendaftar.index') ? 'active' : '' }}"
                >
                    Semua
                </a>

                <a
                    href="{{ route('admin.pendaftar.menunggu') }}"
                    class="filter-btn {{ request()->routeIs('admin.pendaftar.menunggu') ? 'active' : '' }}"
                >
                    Menunggu Verifikasi
                </a>

                <a
                    href="{{ route('admin.pendaftar.perbaikan') }}"
                    class="filter-btn {{ request()->routeIs('admin.pendaftar.perbaikan') ? 'active' : '' }}"
                >
                    Perlu Perbaikan
                </a>

                <a
                    href="{{ route('admin.pendaftar.menungguPenerbitan') }}"
                    class="filter-btn {{ request()->routeIs('admin.pendaftar.menungguPenerbitan') ? 'active' : '' }}"
                >
                    Menunggu Penerbitan
                </a>

                <a
                    href="{{ route('admin.pendaftar.terbit') }}"
                    class="filter-btn {{ request()->routeIs('admin.pendaftar.terbit') ? 'active' : '' }}"
                >
                    AK/I Terbit
                </a>

                <a
                    href="{{ route('admin.pendaftar.ditolak') }}"
                    class="filter-btn {{ request()->routeIs('admin.pendaftar.ditolak') ? 'active' : '' }}"
                >
                    Ditolak
                </a>

            </div>

        </div>


        @if($pendaftar->count())

            {{-- =================================================
                 INFO JUMLAH DATA
            ================================================== --}}
            <div class="table-info">

                <div class="table-info-title">

                    <div class="table-info-icon">
                        ✓
                    </div>

                    <span>
                        Data seluruh pendaftar
                    </span>

                </div>

                <div class="table-info-count">
                    {{ $pendaftar->total() }} Data
                </div>

            </div>


            {{-- =================================================
                 TABEL
            ================================================== --}}
            <div class="pendaftar-table-wrapper">

                <table class="pendaftar-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($pendaftar as $index => $item)

                            <tr>

                                {{-- No --}}
                                <td class="number">
                                    {{ $pendaftar->firstItem() + $index }}
                                </td>


                                {{-- Nomor Pendaftaran --}}
                                <td class="registration">
                                    {{ $item->nomorpendaftaran }}
                                </td>


                                {{-- Nama --}}
                                <td class="name-cell">
                                    {{ $item->namalengkap }}
                                </td>


                                {{-- NIK --}}
                                <td class="nik">
                                    {{ $item->nik }}
                                </td>


                                {{-- Tanggal --}}
                                <td class="date-cell">
                                    {{ $item->created_at
                                        ? $item->created_at->format('d-m-Y H:i')
                                        : '-' }}
                                </td>


                                {{-- Status --}}
                                <td>

                                    @if($item->status === 'MENUNGGU VERIFIKASI')

                                        <span class="status status-menunggu">
                                            Menunggu Verifikasi
                                        </span>

                                    @elseif($item->status === 'PERLU PERBAIKAN')

                                        <span class="status status-perbaikan">
                                            Perlu Perbaikan
                                        </span>

                                    @elseif($item->status === 'MENUNGGU PENERBITAN')

                                        <span class="status status-penerbitan">
                                            Menunggu Penerbitan
                                        </span>

                                    @elseif($item->status === 'AK/I TERBIT')

                                        <span class="status status-terbit">
                                            AK/I Terbit
                                        </span>

                                    @elseif($item->status === 'DITOLAK')

                                        <span class="status status-ditolak">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="status status-default">
                                            {{ $item->status ?? '-' }}
                                        </span>

                                    @endif

                                </td>


                                {{-- Aksi --}}
                                <td>

                                    <a
                                        href="{{ route('admin.pendaftar.show', $item->id) }}"
                                        class="btn-detail"
                                    >
                                        Lihat
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- =================================================
                 PAGINATION
            ================================================== --}}
            <div class="pagination-wrapper">
                {{ $pendaftar->links() }}
            </div>


        @else

            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}
            <div class="empty">

                <div class="empty-icon">
                    📋
                </div>

                <strong>
                    Belum ada data pendaftar
                </strong>

                <p>
                    Data pendaftar akan muncul di halaman ini setelah
                    masyarakat mengirimkan pendaftaran AK/I.
                </p>

            </div>

        @endif

    </section>

</div>

@endsection