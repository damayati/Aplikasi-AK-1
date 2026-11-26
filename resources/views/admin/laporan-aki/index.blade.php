@extends('layouts.admin')

@section('content')
<div class="laporan-aki-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="laporan-heading">

        <div class="heading-left">

            <div class="heading-icon">
                ▥
            </div>

            <div>
                <h2>Laporan Penerbitan AK/I</h2>

                <p>
                    Rekapitulasi data pencari kerja yang telah menerima AK/I.
                </p>
            </div>

        </div>

        <button
            type="button"
            class="btn-cetak"
            onclick="window.print()"
        >
            <span>▤</span>
            Cetak Laporan
        </button>

    </div>


    {{-- =====================================================
         SUMMARY
    ====================================================== --}}
    <div class="laporan-summary">

        <div class="summary-icon">
            ▥
        </div>

        <div class="summary-content">

            <p>Total AK/I Terbit</p>

            <h2>{{ $totalAki }}</h2>

            <small>
                Jumlah data berdasarkan filter tanggal
            </small>

        </div>

        <div class="summary-decoration"></div>

    </div>


    {{-- =====================================================
         FILTER
    ====================================================== --}}
    <div class="laporan-card">

        <div class="laporan-card-heading">

            <div class="card-heading-left">

                <div class="mini-icon">
                    ⚙
                </div>

                <div>

                    <h3>Filter Laporan</h3>

                    <p>
                        Pilih rentang tanggal penerbitan AK/I.
                    </p>

                </div>

            </div>

        </div>


        <form
            action="{{ route('admin.laporan-aki.index') }}"
            method="GET"
            class="filter-form"
        >

            <div class="filter-field">

                <label>
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    name="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                >

            </div>


            <div class="filter-field">

                <label>
                    Tanggal Selesai
                </label>

                <input
                    type="date"
                    name="tanggal_selesai"
                    value="{{ request('tanggal_selesai') }}"
                >

            </div>


            <div class="filter-actions">

                <button
                    type="submit"
                    class="btn-filter"
                >
                    Terapkan Filter
                </button>

                <a
                    href="{{ route('admin.laporan-aki.index') }}"
                    class="btn-reset"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- =====================================================
         DATA TABLE
    ====================================================== --}}
    <div class="laporan-card">

        <div class="laporan-card-heading">

            <div class="card-heading-left">

                <div class="mini-icon mini-icon-green">
                    ✓
                </div>

                <div>

                    <h3>Data Penerbitan AK/I</h3>

                    <p>
                        Daftar pencari kerja yang telah diterbitkan AK/I.
                    </p>

                </div>

            </div>


            <span class="jumlah-data">
                {{ $laporan->total() }} Data
            </span>

        </div>


        <div class="table-container">

            <table class="tabel-laporan">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Nomor Pendaftaran</th>
                        <th>NIK</th>
                        <th>Nama Pencari Kerja</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Terbit</th>
                        <th>Status</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse ($laporan as $index => $aki)

                    <tr>

                        <td class="kolom-no">
                            {{ $laporan->firstItem() + $index }}
                        </td>


                        <td class="nomor-pendaftaran">
                            {{ $aki->pencariKerja->nomorpendaftaran ?? '-' }}
                        </td>


                        <td class="kolom-nik">
                            {{ $aki->pencariKerja->nik ?? '-' }}
                        </td>


                        <td class="nama-pendaftar">
                            {{ $aki->pencariKerja->namalengkap ?? '-' }}
                        </td>


                        <td class="jenis-kelamin">
                            {{ $aki->pencariKerja->jeniskelamin ?? '-' }}
                        </td>


                        <td class="tanggal-terbit">

                            {{ $aki->tanggalterbit
                                ? \Carbon\Carbon::parse($aki->tanggalterbit)->format('d-m-Y')
                                : '-' }}

                        </td>


                        <td>

                            <span class="status-terbit">
                                <span class="status-dot"></span>
                                AK/I TERBIT
                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="7"
                            class="data-kosong"
                        >
                            <div class="empty-icon">
                                ▥
                            </div>

                            <strong>
                                Belum ada data penerbitan AK/I.
                            </strong>

                            <small>
                                Data akan muncul setelah AK/I diterbitkan.
                            </small>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}
        <div class="pagination-area">

            {{ $laporan->links() }}

        </div>

    </div>

</div>


<style>

/* =========================================================
   HALAMAN
========================================================= */

.laporan-aki-page {
    position: relative;
    padding: 5px 2px 30px;
    color: #25473f;
}


/* =========================================================
   HEADER
========================================================= */

.laporan-heading {
    position: relative;
    overflow: hidden;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;

    padding: 22px 25px;
    margin-bottom: 20px;

    border-radius: 18px;

    background:
        radial-gradient(
            circle at 95% 0%,
            rgba(250,204,21,.16),
            transparent 25%
        ),
        linear-gradient(
            135deg,
            #073f33 0%,
            #0b5b49 55%,
            #174f45 100%
        );

    border: 1px solid rgba(255,255,255,.08);

    box-shadow:
        0 13px 32px rgba(6,52,40,.13);
}

.laporan-heading::after {
    content: "";
    position: absolute;
    width: 170px;
    height: 170px;
    right: -75px;
    bottom: -100px;
    border-radius: 50%;
    background: rgba(250,204,21,.08);
    pointer-events: none;
}

.heading-left {
    position: relative;
    z-index: 1;

    display: flex;
    align-items: center;
    gap: 14px;
}

.heading-icon {
    width: 52px;
    height: 52px;
    min-width: 52px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 15px;

    background:
        linear-gradient(
            145deg,
            #facc15,
            #fde68a
        );

    color: #174f45;

    font-size: 24px;
    font-weight: 900;

    box-shadow:
        0 7px 17px rgba(250,204,21,.18);
}

.laporan-heading h2 {
    position: relative;
    z-index: 1;

    font-size: 21px;
    font-weight: 900;

    margin: 0 0 6px;

    color: #ffffff;
}

.laporan-heading p {
    position: relative;
    z-index: 1;

    color: rgba(255,255,255,.75);

    font-size: 13px;
    line-height: 1.5;

    margin: 0;
}


/* =========================================================
   BUTTON CETAK
========================================================= */

.btn-cetak {
    position: relative;
    z-index: 2;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    padding: 11px 16px;

    border: 1px solid rgba(255,255,255,.18);
    border-radius: 10px;

    background:
        linear-gradient(
            135deg,
            #facc15,
            #eab308
        );

    color: #243b35;

    font-size: 12px;
    font-weight: 900;

    cursor: pointer;

    box-shadow:
        0 6px 16px rgba(250,204,21,.17);

    transition:
        transform .18s ease,
        box-shadow .18s ease;
}

.btn-cetak:hover {
    transform: translateY(-2px);

    box-shadow:
        0 10px 21px rgba(250,204,21,.25);
}

.btn-cetak span {
    font-size: 15px;
}


/* =========================================================
   SUMMARY
========================================================= */

.laporan-summary {
    position: relative;
    overflow: hidden;

    display: flex;
    align-items: center;
    gap: 16px;

    min-height: 100px;

    padding: 20px 22px;

    margin-bottom: 20px;

    border-radius: 16px;

    background:
        radial-gradient(
            circle at 100% 0%,
            rgba(250,204,21,.14),
            transparent 27%
        ),
        linear-gradient(
            135deg,
            #edfaf4,
            #f8fffb
        );

    border: 1px solid #cde5da;

    box-shadow:
        0 8px 20px rgba(6,78,59,.07);
}

.summary-decoration {
    position: absolute;

    width: 100px;
    height: 100px;

    right: -30px;
    bottom: -50px;

    border-radius: 50%;

    background: rgba(16,185,129,.08);
}

.summary-icon {
    position: relative;
    z-index: 1;

    width: 54px;
    height: 54px;
    min-width: 54px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 15px;

    background:
        linear-gradient(
            145deg,
            #d9f7e8,
            #bdf1d5
        );

    color: #047857;

    border: 1px solid #b8e7d0;

    font-size: 24px;
    font-weight: 900;
}

.summary-content {
    position: relative;
    z-index: 1;
}

.laporan-summary p {
    margin: 0 0 3px;

    color: #587169;

    font-size: 12px;
    font-weight: 700;
}

.laporan-summary h2 {
    margin: 0 0 3px;

    color: #047857;

    font-size: 30px;
    line-height: 1.1;

    font-weight: 900;
}

.laporan-summary small {
    color: #789089;
    font-size: 11px;
}


/* =========================================================
   CARD
========================================================= */

.laporan-card {
    position: relative;

    overflow: hidden;

    background:
        linear-gradient(
            135deg,
            #ffffff,
            #fbfffd
        );

    border: 1px solid #d7e7e0;

    border-radius: 17px;

    margin-bottom: 20px;

    box-shadow:
        0 9px 24px rgba(6,52,40,.07);
}


/* =========================================================
   CARD HEADING
========================================================= */

.laporan-card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 15px;

    padding: 18px 21px;

    background:
        linear-gradient(
            90deg,
            rgba(16,185,129,.045),
            rgba(250,204,21,.045)
        );

    border-bottom: 1px solid #dce9e4;
}

.card-heading-left {
    display: flex;
    align-items: center;
    gap: 11px;
}

.mini-icon {
    width: 35px;
    height: 35px;
    min-width: 35px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: #fff6d8;
    color: #a16207;

    font-size: 15px;
    font-weight: 900;

    border: 1px solid #fde68a;
}

.mini-icon-green {
    background: #e3f8ee;
    color: #047857;
    border-color: #bdebd4;
}

.laporan-card-heading h3 {
    margin: 0 0 4px;

    color: #214b41;

    font-size: 15px;
    font-weight: 900;
}

.laporan-card-heading p {
    margin: 0;

    color: #71857f;

    font-size: 12px;
    line-height: 1.5;
}


/* =========================================================
   FILTER
========================================================= */

.filter-form {
    display: flex;
    align-items: flex-end;
    gap: 16px;

    padding: 20px;

    flex-wrap: wrap;

    background: rgba(255,255,255,.75);
}

.filter-field {
    flex: 1;
    min-width: 210px;
}

.filter-field label {
    display: block;

    margin-bottom: 7px;

    color: #36564e;

    font-size: 11px;
    font-weight: 900;

    text-transform: uppercase;
    letter-spacing: .3px;
}

.filter-field input {
    width: 100%;
    height: 43px;

    box-sizing: border-box;

    padding: 8px 12px;

    border: 1px solid #d2e2dc;
    border-radius: 10px;

    color: #294a42;
    background: #ffffff;

    outline: none;

    font-size: 13px;
    font-weight: 600;

    box-shadow:
        0 3px 8px rgba(15,65,53,.035);

    transition:
        border-color .18s ease,
        box-shadow .18s ease;
}

.filter-field input:hover {
    border-color: #9acbbd;
}

.filter-field input:focus {
    border-color: #059669;

    box-shadow:
        0 0 0 3px rgba(16,185,129,.11);
}

.filter-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.btn-filter {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    height: 43px;

    padding: 0 16px;

    border: 1px solid #047857;
    border-radius: 10px;

    background:
        linear-gradient(
            135deg,
            #047857,
            #059669
        );

    color: white;

    font-size: 12px;
    font-weight: 900;

    cursor: pointer;

    box-shadow:
        0 6px 14px rgba(4,120,87,.17);

    transition:
        transform .18s ease,
        box-shadow .18s ease;
}

.btn-filter:hover {
    color: white;

    transform: translateY(-2px);

    box-shadow:
        0 9px 18px rgba(4,120,87,.24);
}

.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    height: 43px;

    box-sizing: border-box;

    padding: 0 15px;

    border: 1px solid #d3e1dc;
    border-radius: 10px;

    background: #f4f8f6;

    color: #526b63;

    font-size: 12px;
    font-weight: 800;

    text-decoration: none;

    transition:
        background .18s ease,
        color .18s ease;
}

.btn-reset:hover {
    background: #e8f0ec;
    color: #214b41;
}


/* =========================================================
   JUMLAH DATA
========================================================= */

.jumlah-data {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 7px 12px;

    border-radius: 999px;

    background: #fff7d8;
    color: #9a6700;

    border: 1px solid #fde68a;

    font-size: 11px;
    font-weight: 900;

    white-space: nowrap;
}


/* =========================================================
   TABLE
========================================================= */

.table-container {
    width: 100%;
    overflow-x: auto;
}

.tabel-laporan {
    width: 100%;

    min-width: 980px;

    border-collapse: separate;
    border-spacing: 0;
}

.tabel-laporan th {
    background:
        linear-gradient(
            180deg,
            #edf9f4,
            #e4f5ed
        );

    color: #214b41;

    font-size: 11px;
    font-weight: 900;

    text-transform: uppercase;
    letter-spacing: .3px;

    padding: 14px 13px;

    text-align: left;

    white-space: nowrap;

    border-top: 1px solid #d1e4dc;
    border-bottom: 1px solid #c9ded6;
    border-right: 1px solid #d7e7e0;
}

.tabel-laporan th:first-child {
    border-left: 1px solid #d7e7e0;
}

.tabel-laporan td {
    padding: 14px 13px;

    font-size: 13px;

    color: #405b54;

    border-bottom: 1px solid #dce8e3;
    border-right: 1px solid #e0ebe6;

    white-space: nowrap;

    vertical-align: middle;

    background: rgba(255,255,255,.9);
}

.tabel-laporan td:first-child {
    border-left: 1px solid #e0ebe6;
}

.tabel-laporan tbody tr:nth-child(even) td {
    background: #f8fcfa;
}

.tabel-laporan tbody tr:hover td {
    background:
        linear-gradient(
            90deg,
            #effcf6,
            #fffdf3
        );
}


/* =========================================================
   KOLOM
========================================================= */

.kolom-no {
    width: 55px;

    text-align: center;

    color: #71857f !important;

    font-weight: 900;
}

.nomor-pendaftaran {
    color: #047857 !important;

    font-size: 13px !important;

    font-weight: 900 !important;
}

.kolom-nik {
    color: #29473f !important;

    font-family: "Courier New", monospace;

    font-size: 14px !important;

    font-weight: 700 !important;

    letter-spacing: .45px;
}

.nama-pendaftar {
    color: #173c34 !important;

    font-size: 14px !important;

    font-weight: 850 !important;
}

.jenis-kelamin {
    color: #526b63 !important;

    font-weight: 600 !important;
}

.tanggal-terbit {
    color: #29473f !important;

    font-size: 14px !important;

    font-weight: 750 !important;

    white-space: nowrap;
}


/* =========================================================
   STATUS
========================================================= */

.status-terbit {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    padding: 7px 11px;

    border-radius: 999px;

    background: #e7f9ef;

    color: #047857;

    border: 1px solid #bbf7d0;

    font-size: 10px;
    font-weight: 900;

    white-space: nowrap;
}

.status-dot {
    width: 7px;
    height: 7px;

    min-width: 7px;

    border-radius: 50%;

    background: #10b981;

    box-shadow:
        0 0 0 3px rgba(16,185,129,.12);
}


/* =========================================================
   DATA KOSONG
========================================================= */

.data-kosong {
    text-align: center !important;

    padding: 55px 20px !important;

    color: #71857f !important;

    background: #fbfdfc !important;

    white-space: normal !important;
}

.empty-icon {
    width: 55px;
    height: 55px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 auto 10px;

    border-radius: 16px;

    background:
        linear-gradient(
            145deg,
            #e8f8f0,
            #fff8dc
        );

    border: 1px solid #d6e7df;

    color: #047857;

    font-size: 23px;
}

.data-kosong strong {
    display: block;

    color: #48635b;

    font-size: 13px;

    margin-bottom: 4px;
}

.data-kosong small {
    color: #8a9a95;

    font-size: 11px;
}


/* =========================================================
   PAGINATION
========================================================= */

.pagination-area {
    padding: 17px 20px;

    background: #f8fcfa;

    border-top: 1px solid #dfeae5;

    overflow-x: auto;
}

.pagination-area nav {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
}

.pagination-area svg {
    width: 17px;
    height: 17px;
}

.pagination-area a,
.pagination-area span {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-width: 36px;
    min-height: 36px;

    margin: 2px;

    padding: 0 10px;

    border: 1px solid #d4e2dc;

    border-radius: 9px;

    text-decoration: none;

    font-size: 12px;
    font-weight: 800;
}

.pagination-area a {
    color: #17604f;

    background: white;
}

.pagination-area a:hover {
    color: white;

    background: #047857;

    border-color: #047857;
}

.pagination-area span {
    color: #7a8d87;

    background: #f2f6f4;
}

.pagination-area span[aria-current="page"] {
    color: white;

    background:
        linear-gradient(
            135deg,
            #047857,
            #059669
        );

    border-color: #047857;

    box-shadow:
        0 5px 12px rgba(4,120,87,.18);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 850px) {

    .laporan-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .btn-cetak {
        width: 100%;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .filter-actions {
        grid-column: span 2;
    }

}

@media (max-width: 600px) {

    .laporan-aki-page {
        padding: 2px 0 20px;
    }

    .laporan-heading {
        padding: 18px;
        border-radius: 15px;
    }

    .heading-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 13px;
        font-size: 20px;
    }

    .laporan-heading h2 {
        font-size: 17px;
    }

    .laporan-heading p {
        font-size: 12px;
    }

    .laporan-summary {
        padding: 17px;
    }

    .filter-form {
        display: block;
        padding: 17px;
    }

    .filter-field {
        margin-bottom: 14px;
    }

    .filter-actions {
        width: 100%;
    }

    .btn-filter,
    .btn-reset {
        flex: 1;
    }

    .laporan-card-heading {
        align-items: flex-start;
        flex-direction: column;
        padding: 16px;
    }

}


/* =========================================================
   PRINT
   FUNGSI CETAK TETAP SAMA
========================================================= */

@media print {

    .main-sidebar,
    .main-header,
    .main-footer,
    .admin-sidebar,
    .admin-navbar,
    .laporan-heading .btn-cetak,
    .laporan-card:first-of-type,
    .pagination-area {
        display: none !important;
    }

    .laporan-aki-page {
        padding: 0;
    }

    .laporan-card,
    .laporan-summary {
        box-shadow: none;
    }

    .table-container {
        overflow: visible;
    }

    .tabel-laporan {
        min-width: 100%;
    }

    .tabel-laporan th,
    .tabel-laporan td {
        color: #000 !important;
        background: #fff !important;
        border: 1px solid #999 !important;
    }

    .status-terbit {
        color: #000 !important;
        background: #fff !important;
        border: 1px solid #777 !important;
    }

    .status-dot {
        display: none;
    }

    @page {
        size: landscape;
        margin: 1cm;
    }
}

</style>
@endsection