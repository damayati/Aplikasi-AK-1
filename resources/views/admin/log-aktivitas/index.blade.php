
@extends('layouts.admin')

@section('content')
<style>
    .log-page {
        width: 100%;
        padding: 0 0 25px;
        color: #075b50;
        background: #edf5ef;
        border: 1px solid #c8dfd2;
        border-radius: 0 0 16px 16px;
        overflow: hidden;
    }

    .log-page * {
        box-sizing: border-box;
    }

    /* HEADER HIJAU */
    .log-page .log-header {
        background: linear-gradient(110deg, #075b4d, #08735e);
        padding: 23px 26px;
        border-bottom: 2px solid #e7c653;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .log-page .log-heading h4 {
        font-size: 23px;
        font-weight: 750;
        color: #ffd45e;
        margin: 0 0 6px;
    }

    .log-page .log-heading p {
        margin: 0;
        color: #e1f5eb;
        font-size: 13px;
    }

    /* RINGKASAN */
    .log-page .summary-section {
        padding: 19px 23px;
        background: #edf5ef;
        border-bottom: 1px solid #d7e7dc;
    }

    .log-page .log-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(150px, 180px));
        gap: 12px;
    }

    .log-page .summary-card {
        background: #fff;
        border: 1px solid #d1e4d8;
        border-radius: 11px;
        padding: 14px 16px;
        min-height: 86px;
        box-shadow: 0 2px 6px rgba(0, 70, 50, .035);
        transition: .2s ease;
    }

    .log-page .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 70, 50, .08);
    }

    .log-page .summary-label {
        color: #668477;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .log-page .summary-number {
        font-size: 27px;
        font-weight: 750;
        color: #006653;
        line-height: 1.2;
    }

    .log-page .summary-note {
        display: block;
        margin-top: 5px;
        color: #92a99e;
        font-size: 11px;
    }

    /* BAGIAN TABEL */
    .log-page .content-card {
        background: #f8fbf8;
        padding: 21px;
        border-bottom: 1px solid #d8e8dc;
    }

    .log-page .section-title {
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 5px;
        color: #075b50;
    }

    .log-page .section-description {
        font-size: 12px;
        color: #78958a;
        margin-bottom: 19px;
    }

    /* FILTER */
    .log-page .filter-form {
        display: grid;
        grid-template-columns: minmax(180px, 2fr) minmax(140px, 1fr) minmax(140px, 1fr) auto;
        gap: 10px;
        align-items: center;
        margin-bottom: 19px;
    }

    .log-page .filter-input {
        width: 100%;
        height: 40px;
        border: 1px solid #d2e2d8;
        border-radius: 8px;
        padding: 0 12px;
        font-size: 12px;
        color: #365e52;
        background: #fff;
        outline: none;
    }

    .log-page .filter-input:focus {
        border-color: #159477;
        box-shadow: 0 0 0 3px rgba(21, 148, 119, .10);
    }

    .log-page .filter-input::placeholder {
        color: #9aafa5;
    }

    .log-page .filter-actions {
        display: flex;
        gap: 7px;
    }

    .log-page .btn-log {
        height: 40px;
        padding: 0 16px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .2s ease;
    }

    .log-page .btn-search {
        color: #174c3c;
        background: linear-gradient(135deg, #f4d36d, #dfb63e);
        border-bottom: 2px solid #c99e29;
    }

    .log-page .btn-search:hover {
        background: #e4bd4d;
        color: #174c3c;
    }

    .log-page .btn-reset {
        color: #08705b;
        background: #e4f2e9;
        border: 1px solid #c9e2d3;
    }

    .log-page .btn-reset:hover {
        background: #d5eadc;
    }

    /* TABEL */
    .log-page .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #cfe3d7;
        border-radius: 11px;
        background: #fff;
    }

    .log-page table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        margin: 0;
    }

    .log-page table thead th {
        background: #d9eee3;
        color: #006653;
        font-size: 12px;
        font-weight: 750;
        padding: 14px 13px;
        text-align: left;
        border-bottom: 1px solid #c4dfd0;
        white-space: nowrap;
    }

    .log-page table tbody td {
        padding: 14px 13px;
        font-size: 12px;
        color: #58786b;
        border-bottom: 1px solid #e5eee8;
        vertical-align: middle;
        line-height: 1.6;
    }

    .log-page table tbody td strong {
        color: #006653;
        font-weight: 750;
    }

    .log-page table tbody tr:last-child td {
        border-bottom: none;
    }

    .log-page table tbody tr:hover {
        background: #f1f8f3;
    }

    .log-page .activity-badge {
        display: inline-block;
        background: #e0f3e9;
        color: #08745d;
        padding: 6px 11px;
        border: 1px solid #c1e5d0;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* DATA KOSONG */
    .log-page .empty-state {
        padding: 42px 15px;
        text-align: center;
        color: #8aa398;
    }

    .log-page .empty-state strong {
        display: block;
        color: #08705b;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .log-page .empty-state p {
        margin: 0;
        font-size: 12px;
    }

    /* PAGINATION */
    .log-page .pagination {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 18px;
    }

    .log-page .pagination a,
    .log-page .pagination span {
        padding: 7px 12px;
        border: 1px solid #d2e4d9;
        border-radius: 7px;
        color: #08705b;
        text-decoration: none;
        font-size: 12px;
        background: #fff;
    }

    .log-page .pagination a:hover {
        background: #e5f3e9;
    }

    .log-page .pagination .active span {
        background: #08705b;
        color: #fff;
        border-color: #08705b;
    }

    /* INFORMASI */
    .log-page .log-info {
        padding: 17px 23px 20px;
        background: linear-gradient(110deg, #edf5ef, #f0f2df);
        color: #527969;
        font-size: 12px;
        line-height: 1.9;
    }

    .log-page .log-info strong {
        color: #08705b;
        display: block;
        margin-bottom: 3px;
        font-size: 12px;
    }

    .log-page .log-info p {
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 850px) {
        .log-page .filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .log-page .filter-actions {
            grid-column: span 2;
        }
    }

    @media (max-width: 600px) {
        .log-page .log-header {
            padding: 20px 16px;
        }

        .log-page .log-heading h4 {
            font-size: 20px;
        }

        .log-page .log-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .log-page .summary-section {
            padding: 15px;
        }

        .log-page .content-card {
            padding: 15px;
        }

        .log-page .filter-form {
            grid-template-columns: 1fr;
        }

        .log-page .filter-actions {
            grid-column: auto;
            width: 100%;
        }

        .log-page .filter-actions .btn-log {
            flex: 1;
        }

        .log-page .log-info {
            padding: 15px;
        }
    }
</style>

<div class="log-page">

    <!-- HEADER -->
    <div class="log-header">
        <div class="log-heading">
            <h4>✦ Log Aktivitas</h4>
            <p>Riwayat aktivitas admin selama menggunakan Sistem Informasi AK/I.</p>
        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="summary-section">
        <div class="log-summary">

            <div class="summary-card">
                <div class="summary-label">Total Aktivitas</div>
                <div class="summary-number">
                    {{ number_format($totalAktivitas) }}
                </div>
                <span class="summary-note">Seluruh aktivitas tercatat</span>
            </div>

            <div class="summary-card">
                <div class="summary-label">Aktivitas Hari Ini</div>
                <div class="summary-number">
                    {{ number_format($aktivitasHariIni) }}
                </div>
                <span class="summary-note">Aktivitas pada hari ini</span>
            </div>

        </div>
    </div>

    <!-- RIWAYAT AKTIVITAS -->
    <div class="content-card">

        <h5 class="section-title">Riwayat Aktivitas</h5>
        <p class="section-description">
            Daftar aktivitas admin yang tersimpan di dalam sistem.
        </p>

        <!-- FILTER -->
        <form action="{{ route('admin.log-aktivitas.index') }}"
              method="GET"
              class="filter-form">

            <input type="text"
                   name="search"
                   class="filter-input"
                   placeholder="Cari admin atau aktivitas..."
                   value="{{ request('search') }}">

            <input type="date"
                   name="tanggal_mulai"
                   class="filter-input"
                   value="{{ request('tanggal_mulai') }}"
                   aria-label="Tanggal mulai">

            <input type="date"
                   name="tanggal_akhir"
                   class="filter-input"
                   value="{{ request('tanggal_akhir') }}"
                   aria-label="Tanggal akhir">

            <div class="filter-actions">
                <button type="submit" class="btn-log btn-search">
                    Cari
                </button>

                <a href="{{ route('admin.log-aktivitas.index') }}"
                   class="btn-log btn-reset">
                    Reset
                </a>
            </div>

        </form>

        <!-- TABEL -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="60">No.</th>
                        <th>Admin</th>
                        <th>Aktivitas</th>
                        <th>Keterangan</th>
                        <th>Tanggal & Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($aktivitas as $index => $log)
                        <tr>
                            <td>{{ $aktivitas->firstItem() + $index }}</td>

                            <td>
                                <strong>
                                    {{ $log->admin->name ?? 'Admin tidak tersedia' }}
                                </strong>
                            </td>

                            <td>
                                <span class="activity-badge">
                                    {{ $log->aktivitas }}
                                </span>
                            </td>

                            <td>{{ $log->keterangan ?? '-' }}</td>

                            <td>
                                {{ $log->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <strong>Belum Ada Aktivitas</strong>
                                    <p>Belum ada data aktivitas yang dapat ditampilkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $aktivitas->links() }}

    </div>

    <!-- INFORMASI -->
    <div class="log-info">
        <strong>✦ Informasi Log Aktivitas</strong>
        <p>Halaman ini menampilkan riwayat aktivitas admin yang tersimpan di dalam sistem.</p>
        <p>Data aktivitas dapat dicari dan disaring berdasarkan tanggal untuk memudahkan pemantauan.</p>
    </div>

</div>
@endsection
