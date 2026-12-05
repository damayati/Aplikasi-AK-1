
@extends('layouts.admin')

@section('content')

<div class="laporan-aki-page">

    {{-- HEADER --}}
    <div class="laporan-heading">
        <div class="heading-left">
            <div class="heading-icon">▥</div>
            <div>
                <h2>Laporan Penerbitan AK/I</h2>
                <p>Rekapitulasi data pencari kerja yang telah menerima AK/I.</p>
            </div>
        </div>

        <button type="button" class="btn-cetak" onclick="window.print()">
            <span>▤</span> Cetak Laporan
        </button>
    </div>

    {{-- SUMMARY --}}
    <div class="laporan-summary">
        <div class="summary-icon">▥</div>
        <div class="summary-content">
            <p>Total AK/I Terbit</p>
            <h2>{{ $totalAki }}</h2>
            <small>Jumlah data berdasarkan filter tanggal</small>
        </div>
        <div class="summary-decoration"></div>
    </div>

    {{-- FILTER --}}
    <div class="laporan-card filter-card">
        <div class="laporan-card-heading">
            <div class="card-heading-left">
                <div class="mini-icon">⚙</div>
                <div>
                    <h3>Filter Laporan</h3>
                    <p>Pilih rentang tanggal penerbitan AK/I.</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.laporan-aki.index') }}"
              method="GET" class="filter-form">

            <div class="filter-field">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai"
                       value="{{ request('tanggal_mulai') }}">
            </div>

            <div class="filter-field">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai"
                       value="{{ request('tanggal_selesai') }}">
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.laporan-aki.index') }}"
                   class="btn-reset">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL TAMPILAN APLIKASI --}}
    <div class="laporan-card data-card">

        <div class="laporan-card-heading">
            <div class="card-heading-left">
                <div class="mini-icon mini-icon-green">✓</div>
                <div>
                    <h3>Data Penerbitan AK/I</h3>
                    <p>Daftar pencari kerja yang telah diterbitkan AK/I.</p>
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
                            <td colspan="7" class="data-kosong">
                                <div class="empty-icon">▥</div>
                                <strong>Belum ada data penerbitan AK/I.</strong>
                                <small>Data akan muncul setelah AK/I diterbitkan.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-area">
            {{ $laporan->links() }}
        </div>
    </div>


    {{-- =====================================================
         KHUSUS CETAK LAPORAN
         ===================================================== --}}
    <div class="print-report">

        <div class="print-title">
            <h2>Laporan Penerbitan AK/I</h2>
            <p>
                Rekapitulasi data pencari kerja yang telah menerima
                Kartu Tanda Bukti Pendaftaran Pencari Kerja (AK/I).
            </p>
        </div>

        <table class="print-info">
            <tbody>
                <tr>
                    <th>Periode Laporan</th>
                    <td>:</td>
                    <td>
                        {{ request('tanggal_mulai')
                            ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d-m-Y')
                            : 'Semua Periode' }}
                        s.d.
                        {{ request('tanggal_selesai')
                            ? \Carbon\Carbon::parse(request('tanggal_selesai'))->format('d-m-Y')
                            : 'Sekarang' }}
                    </td>

                    <th>Tanggal Cetak</th>
                    <td>:</td>
                    <td>{{ now()->format('d-m-Y') }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>:</td>
                    <td>AK/I Terbit</td>

                    <th>Jenis Kelamin</th>
                    <td>:</td>
                    <td>Semua</td>
                </tr>
            </tbody>
        </table>

        <table class="print-total">
            <tbody>
                <tr>
                    <th>Total Data Penerbitan AK/I</th>
                    <td>{{ $totalAki }}</td>
                </tr>
            </tbody>
        </table>

        <h3 class="print-table-heading">Data Penerbitan AK/I</h3>

        <table class="print-table">
            <thead>
                <tr>
                    <th class="p-no">NO.</th>
                    <th class="p-nomor">NOMOR PENDAFTARAN</th>
                    <th class="p-nik">NIK</th>
                    <th class="p-nama">NAMA PENCARI KERJA</th>
                    <th class="p-jk">JENIS KELAMIN</th>
                    <th class="p-tanggal">TANGGAL TERBIT</th>
                    <th class="p-status">STATUS</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($laporan as $index => $aki)
                    <tr>
                        <td>{{ $laporan->firstItem() + $index }}</td>

                        <td>
                            {{ $aki->pencariKerja->nomorpendaftaran ?? '-' }}
                        </td>

                        <td>
                            {{ $aki->pencariKerja->nik ?? '-' }}
                        </td>

                        <td>
                            {{ $aki->pencariKerja->namalengkap ?? '-' }}
                        </td>

                        <td>
                            {{ $aki->pencariKerja->jeniskelamin ?? '-' }}
                        </td>

                        <td>
                            {{ $aki->tanggalterbit
                                ? \Carbon\Carbon::parse($aki->tanggalterbit)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td><strong>AK/I TERBIT</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data penerbitan AK/I.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="print-footer">
            <span>Sistem Informasi AK/I</span>
            <span>Dicetak pada {{ now()->format('d-m-Y') }}</span>
        </div>

    </div>

</div>


<style>

/* =====================================================
   TAMPILAN APLIKASI
===================================================== */

.laporan-aki-page {
    padding: 5px 2px 30px;
    color: #25473f;
}

.laporan-aki-page * {
    box-sizing: border-box;
}

/* HEADER */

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
    background: linear-gradient(135deg, #073f33, #0b5b49, #174f45);
    box-shadow: 0 13px 32px rgba(6,52,40,.13);
}

.heading-left {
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
    background: linear-gradient(145deg, #facc15, #fde68a);
    color: #174f45;
    font-size: 24px;
    font-weight: 900;
}

.laporan-heading h2 {
    margin: 0 0 6px;
    color: white;
    font-size: 21px;
    font-weight: 900;
}

.laporan-heading p {
    margin: 0;
    color: rgba(255,255,255,.8);
    font-size: 13px;
}

/* CETAK BUTTON */

.btn-cetak {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 17px;
    border: none;
    border-radius: 10px;
    background: #facc15;
    color: #263b32;
    font-size: 12px;
    font-weight: 900;
    cursor: pointer;
    transition: .2s;
}

.btn-cetak:hover {
    background: #eab308;
    transform: translateY(-2px);
}

/* SUMMARY */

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
    background: linear-gradient(135deg, #edfaf4, #f8fffb);
    border: 1px solid #cde5da;
}

.summary-icon {
    width: 54px;
    height: 54px;
    min-width: 54px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 15px;
    background: #d9f7e8;
    color: #047857;
    font-size: 24px;
    font-weight: 900;
}

.summary-content p {
    margin: 0 0 3px;
    font-size: 12px;
    color: #587169;
    font-weight: 700;
}

.summary-content h2 {
    margin: 0 0 3px;
    font-size: 30px;
    color: #047857;
    font-weight: 900;
}

.summary-content small {
    color: #789089;
    font-size: 11px;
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

/* CARD */

.laporan-card {
    overflow: hidden;
    margin-bottom: 20px;
    background: #fff;
    border: 1px solid #d7e7e0;
    border-radius: 17px;
    box-shadow: 0 9px 24px rgba(6,52,40,.07);
}

.laporan-card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 18px 21px;
    background: linear-gradient(90deg, #f1faf6, #fffdf3);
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
}

/* FILTER */

.filter-form {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    padding: 20px;
    flex-wrap: wrap;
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
}

.filter-field input {
    width: 100%;
    height: 43px;
    padding: 8px 12px;
    border: 1px solid #d2e2dc;
    border-radius: 10px;
    outline: none;
    color: #294a42;
    background: white;
}

.filter-field input:focus {
    border-color: #059669;
    box-shadow: 0 0 0 3px rgba(16,185,129,.11);
}

.filter-actions {
    display: flex;
    gap: 8px;
}

.btn-filter,
.btn-reset {
    height: 43px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 16px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 900;
    cursor: pointer;
    text-decoration: none;
}

.btn-filter {
    border: 1px solid #047857;
    background: #047857;
    color: white;
}

.btn-filter:hover {
    background: #059669;
    color: white;
}

.btn-reset {
    border: 1px solid #d3e1dc;
    background: #f4f8f6;
    color: #526b63;
}

/* JUMLAH DATA */

.jumlah-data {
    padding: 7px 12px;
    border-radius: 999px;
    background: #fff7d8;
    color: #9a6700;
    border: 1px solid #fde68a;
    font-size: 11px;
    font-weight: 900;
    white-space: nowrap;
}

/* TABEL APLIKASI */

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
    padding: 14px 13px;
    background: #e9f7f0;
    color: #214b41;
    font-size: 11px;
    font-weight: 900;
    text-transform: uppercase;
    text-align: left;
    white-space: nowrap;
    border: 1px solid #d7e7e0;
}

.tabel-laporan td {
    padding: 14px 13px;
    color: #405b54;
    font-size: 13px;
    border-bottom: 1px solid #dce8e3;
    border-right: 1px solid #e0ebe6;
    white-space: nowrap;
}

.tabel-laporan tbody tr:nth-child(even) td {
    background: #f8fcfa;
}

.tabel-laporan tbody tr:hover td {
    background: #effcf6;
}

.kolom-no {
    text-align: center;
    font-weight: 900;
}

.nomor-pendaftaran {
    color: #047857 !important;
    font-weight: 900;
}

.kolom-nik {
    font-family: "Courier New", monospace;
    font-weight: 700;
}

.nama-pendaftar {
    color: #173c34 !important;
    font-weight: 850;
}

.jenis-kelamin {
    font-weight: 600;
}

.tanggal-terbit {
    font-weight: 750;
}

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
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10b981;
}

.data-kosong {
    padding: 45px 20px !important;
    text-align: center;
    white-space: normal !important;
}

.empty-icon {
    margin-bottom: 10px;
    font-size: 25px;
    color: #047857;
}

.data-kosong strong,
.data-kosong small {
    display: block;
}

/* PAGINATION */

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

.pagination-area span {
    color: #7a8d87;
    background: #f2f6f4;
}

.pagination-area span[aria-current="page"] {
    color: white;
    background: #047857;
    border-color: #047857;
}

/* =====================================================
   KHUSUS CETAK
===================================================== */

.print-report {
    display: none;
}

/* RESPONSIVE */

@media(max-width:850px) {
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

@media(max-width:600px) {
    .laporan-heading {
        padding: 18px;
    }

    .laporan-heading h2 {
        font-size: 17px;
    }

    .filter-form {
        display: block;
    }

    .filter-field {
        margin-bottom: 14px;
    }

    .filter-actions {
        width: 100%;
    }

    .filter-actions button,
    .filter-actions a {
        flex: 1;
    }
}

/* =====================================================
   PRINT LANDSCAPE - FULL WIDTH
===================================================== */

@media print {

    @page {
        size: A4 landscape;
        margin: 10mm;
    }

    html,
    body {
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        overflow: visible !important;
    }

    /* Hilangkan tampilan aplikasi */
    body * {
        visibility: hidden !important;
    }

    /* Tampilkan hanya laporan cetak */
    .print-report,
    .print-report * {
        visibility: visible !important;
    }

    .print-report {
        display: block !important;

        position: absolute !important;
        top: 0 !important;
        left: 0 !important;

        width: 100% !important;
        max-width: none !important;
        min-width: 0 !important;

        margin: 0 !important;
        padding: 0 !important;

        background: white !important;
        color: #000 !important;

        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 10px !important;
    }

    /* JUDUL */

    .print-title {
        width: 100%;
        text-align: center;
        margin: 0 0 16px;
    }

    .print-title h2 {
        margin: 0 0 5px;
        font-size: 19px;
        font-weight: bold;
        color: #000;
    }

    .print-title p {
        margin: 0;
        font-size: 10px;
        color: #000;
    }

    /* INFORMASI LAPORAN */

    .print-info,
    .print-total,
    .print-table {
        width: 100% !important;
        max-width: none !important;
        border-collapse: collapse !important;
        table-layout: fixed !important;
        margin: 0 !important;
    }

    .print-info {
        margin-bottom: 9px !important;
    }

    .print-info th,
    .print-info td {
        border: 1px solid #888 !important;
        padding: 6px 8px !important;
        font-size: 9px !important;
        color: #000 !important;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .print-info th {
        width: 16%;
        font-weight: bold;
    }

    .print-info td:nth-child(2),
    .print-info td:nth-child(5) {
        width: 3%;
        text-align: center;
    }

    .print-info td:nth-child(3),
    .print-info td:nth-child(6) {
        width: 15%;
    }

    /* TOTAL DATA */

    .print-total {
        margin-bottom: 12px !important;
    }

    .print-total th,
    .print-total td {
        border: 1px solid #888 !important;
        padding: 7px 9px !important;
        font-size: 10px !important;
        text-align: left;
        color: #000 !important;
    }

    .print-total th {
        width: 85%;
    }

    .print-total td {
        font-weight: bold;
    }

    /* JUDUL TABEL */

    .print-table-heading {
        margin: 0 0 7px !important;
        font-size: 12px !important;
        font-weight: bold !important;
        color: #000 !important;
    }

    /* TABEL UTAMA */

    .print-table {
        width: 100% !important;
        table-layout: fixed !important;
        border-collapse: collapse !important;
    }

    .print-table th,
    .print-table td {
        border: 1px solid #777 !important;
        padding: 9px 7px !important;

        color: #000 !important;
        background: white !important;

        font-size: 9px !important;
        line-height: 1.4 !important;

        text-align: center !important;
        vertical-align: middle !important;

        overflow-wrap: anywhere !important;
        white-space: normal !important;
    }

    .print-table th {
        font-weight: bold !important;
        background: #f1f1f1 !important;
    }

    /* PROPORSI LEBAR KOLOM */

    .print-table .p-no {
        width: 5%;
    }

    .print-table .p-nomor {
        width: 17%;
    }

    .print-table .p-nik {
        width: 16%;
    }

    .print-table .p-nama {
        width: 19%;
    }

    .print-table .p-jk {
        width: 13%;
    }

    .print-table .p-tanggal {
        width: 15%;
    }

    .print-table .p-status {
        width: 15%;
    }

    .print-table tbody tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .print-table thead {
        display: table-header-group;
    }

    /* FOOTER */

    .print-footer {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin-top: 15px;
        padding-top: 7px;
        border-top: 1px solid #aaa;
        font-size: 9px;
        color: #333;
    }

    /* HINDARI EFEK LAYOUT ADMIN */

    .laporan-aki-page,
    .print-report {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        transform: none !important;
    }

    .print-report {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
    }

    /* WARNA TETAP TERBACA */
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}

</style>

@endsection
