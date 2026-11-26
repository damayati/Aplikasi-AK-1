@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <style>
        /* =========================================================
           DATA KEAHLIAN
           TAMPILAN SAJA - LOGIKA TIDAK DIUBAH
        ========================================================= */

        .keahlian-page {
            color: #17352f;
        }

        /* HEADER */
        .keahlian-header {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 90% 20%, rgba(253, 224, 71, .15), transparent 28%),
                radial-gradient(circle at 10% 100%, rgba(52, 211, 153, .16), transparent 30%),
                linear-gradient(135deg, #073b32 0%, #0b5143 55%, #06352e 100%);
            border: 1px solid #176353;
            border-radius: 18px;
            padding: 25px 28px;
            margin-bottom: 22px;
            box-shadow:
                0 12px 30px rgba(4, 45, 37, .18),
                inset 0 1px 0 rgba(255,255,255,.08);
        }

        .keahlian-header::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            right: -45px;
            top: -65px;
            border-radius: 50%;
            background: rgba(253, 224, 71, .08);
        }

        .keahlian-header-content {
            position: relative;
            z-index: 2;
        }

        .keahlian-title {
            margin: 0 0 7px;
            color: #ffffff;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.3px;
        }

        .keahlian-subtitle {
            color: #c6e6dc;
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
        }

        .keahlian-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 17px;
            padding: 9px 14px;
            border-radius: 9px;
            border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.08);
            color: #ffffff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .keahlian-back:hover {
            background: rgba(255,255,255,.15);
            color: #fde047;
            text-decoration: none;
            transform: translateY(-1px);
        }

        /* ALERT */
        .keahlian-alert {
            padding: 13px 17px;
            border-radius: 11px;
            margin-bottom: 18px;
            border: 1px solid transparent;
            font-size: 13px;
        }

        /* CARD */
        .keahlian-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #ffffff 0%, #f8fcfa 100%);
            border: 2px solid #cbded8;
            border-radius: 17px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow:
                0 7px 20px rgba(7, 59, 50, .08),
                0 1px 0 rgba(255,255,255,.9) inset;
        }

        .keahlian-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(
                90deg,
                #34d399,
                #10b981,
                #fde047
            );
        }

        .keahlian-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #d8e7e2;
        }

        .keahlian-card-heading h5 {
            margin: 0 0 5px;
            color: #123c34;
            font-size: 17px;
            font-weight: 800;
        }

        .keahlian-card-heading p {
            margin: 0;
            color: #71847e;
            font-size: 12px;
        }

        .keahlian-total {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 20px;
            background: #e5f7ef;
            border: 1px solid #b7e5d1;
            color: #08724f;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* FORM */
        .keahlian-label {
            display: block;
            margin-bottom: 8px;
            color: #24473f;
            font-size: 13px;
            font-weight: 800;
        }

        .keahlian-input {
            width: 100%;
            border: 2px solid #d2e1dc;
            border-radius: 10px;
            padding: 11px 13px;
            background: #ffffff;
            color: #183d35;
            outline: none;
            font-size: 13px;
            transition: .2s ease;
        }

        .keahlian-input::placeholder {
            color: #9aa9a5;
        }

        .keahlian-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16,185,129,.10);
        }

        /* BUTTON */
        .keahlian-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: none;
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            transition: .2s ease;
        }

        .keahlian-btn-primary {
            background: linear-gradient(135deg, #07845d, #10b981);
            color: #ffffff;
            box-shadow: 0 5px 12px rgba(16,185,129,.18);
        }

        .keahlian-btn-primary:hover {
            background: linear-gradient(135deg, #056b4c, #0a9f70);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 7px 15px rgba(16,185,129,.25);
        }

        .keahlian-btn-secondary {
            background: #edf4f1;
            border: 1px solid #d2e1dc;
            color: #31564d;
        }

        .keahlian-btn-secondary:hover {
            background: #dfece7;
            color: #123c34;
            text-decoration: none;
        }

        /* TABLE */
        .keahlian-table-wrap {
            overflow-x: auto;
            border: 2px solid #cbded8;
            border-radius: 12px;
        }

        .keahlian-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 700px;
        }

        .keahlian-table th {
            background: linear-gradient(180deg, #e8f5f0, #dceee8);
            color: #17463c;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .35px;
            padding: 14px;
            text-align: left;
            border-right: 1px solid #c5dbd4;
            border-bottom: 2px solid #b7d2ca;
            white-space: nowrap;
        }

        .keahlian-table th:last-child {
            border-right: none;
        }

        .keahlian-table td {
            padding: 14px;
            color: #38564f;
            font-size: 13px;
            border-right: 1px solid #d9e6e1;
            border-bottom: 1px solid #d9e6e1;
            background: #ffffff;
            vertical-align: middle;
        }

        .keahlian-table td:last-child {
            border-right: none;
        }

        .keahlian-table tbody tr:nth-child(even) td {
            background: #f6faf8;
        }

        .keahlian-table tbody tr:hover td {
            background: #eaf8f2;
        }

        .keahlian-table tbody tr:last-child td {
            border-bottom: none;
        }

        .keahlian-number {
            color: #6d827c;
            font-weight: 800;
        }

        .keahlian-name {
            color: #123c34;
            font-weight: 800;
        }

        /* STATUS */
        .keahlian-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .keahlian-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .keahlian-aktif {
            background: #dcf8eb;
            border: 1px solid #a9e4c8;
            color: #08724f;
        }

        .keahlian-aktif::before {
            background: #10b981;
        }

        .keahlian-nonaktif {
            background: #fff0e6;
            border: 1px solid #f4c9aa;
            color: #b45309;
        }

        .keahlian-nonaktif::before {
            background: #f59e0b;
        }

        /* ACTION */
        .keahlian-action {
            border: 1px solid transparent;
            padding: 7px 11px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 800;
            transition: .2s ease;
        }

        .keahlian-edit {
            background: #e5f0ff;
            border-color: #bfd6f7;
            color: #245da8;
        }

        .keahlian-edit:hover {
            background: #cfe2ff;
            color: #174a8a;
        }

        .keahlian-delete {
            background: #fff0f0;
            border-color: #f1caca;
            color: #c53b3b;
        }

        .keahlian-delete:hover {
            background: #ffe0e0;
            color: #a92d2d;
        }

        /* PAGINATION */
        .keahlian-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
        }

        .keahlian-pagination-info {
            color: #71847e;
            font-size: 12px;
        }

        .keahlian-pagination-info strong {
            color: #31564d;
        }

        .keahlian-page-link,
        .keahlian-page-disabled,
        .keahlian-page-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 7px 13px;
            border-radius: 9px;
            font-size: 12px;
            text-decoration: none;
            font-weight: 800;
        }

        .keahlian-page-link {
            background: #e5f4ee;
            border: 1px solid #c1ddd3;
            color: #08724f;
        }

        .keahlian-page-link:hover {
            background: #08724f;
            border-color: #08724f;
            color: #ffffff;
            text-decoration: none;
        }

        .keahlian-page-disabled {
            background: #eef2f1;
            border: 1px solid #d9e2df;
            color: #9aa8a4;
        }

        .keahlian-page-number {
            background: linear-gradient(135deg, #075c48, #0b8061);
            color: #ffffff;
            border: 1px solid #075c48;
            box-shadow: 0 4px 10px rgba(7,92,72,.18);
        }

        /* EMPTY */
        .keahlian-empty {
            text-align: center;
            padding: 35px 20px !important;
            color: #879892 !important;
        }

        /* EDIT */
        #formEditKeahlian {
            border-color: #b7d9ce;
            background:
                radial-gradient(circle at 100% 0%, rgba(16,185,129,.08), transparent 28%),
                linear-gradient(145deg, #ffffff, #f2faf7);
        }

        /* RESPONSIVE */
        @media(max-width: 700px) {

            .keahlian-header {
                padding: 21px;
            }

            .keahlian-title {
                font-size: 21px;
            }

            .keahlian-card {
                padding: 17px;
            }

            .keahlian-card-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .keahlian-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .keahlian-pagination > div:last-child {
                width: 100%;
                display: flex;
                flex-wrap: wrap;
            }
        }
    </style>

    <div class="keahlian-page">

        {{-- HEADER --}}
        <div class="keahlian-header">
            <div class="keahlian-header-content">

                <h3 class="keahlian-title">
                    Data Keahlian
                </h3>

                <p class="keahlian-subtitle">
                    Kelola daftar keahlian pencari kerja yang digunakan
                    dalam sistem informasi AK/I.
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   class="keahlian-back">
                    ← Kembali ke Dashboard
                </a>

            </div>
        </div>

        {{-- PESAN BERHASIL --}}
        @if(session('success'))
            <div class="keahlian-alert alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- PESAN ERROR --}}
        @if(session('error'))
            <div class="keahlian-alert alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDASI --}}
        @if($errors->any())
            <div class="keahlian-alert alert alert-danger">

                <strong>
                    Periksa kembali data yang diisi:
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        {{-- TAMBAH KEAHLIAN --}}
        <div class="keahlian-card">

            <div class="keahlian-card-heading">

                <div>
                    <h5>
                        Tambah Keahlian
                    </h5>

                    <p>
                        Masukkan nama keahlian baru ke dalam data master.
                    </p>
                </div>

            </div>

            <form action="{{ route('admin.keahlian.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="keahlian-label">
                        Nama Keahlian
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="keahlian-input"
                        placeholder="Contoh: Microsoft Office"
                        value="{{ old('nama') }}"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="keahlian-btn keahlian-btn-primary"
                >
                    + Tambah Keahlian
                </button>

            </form>

        </div>

        {{-- DAFTAR KEAHLIAN --}}
        <div class="keahlian-card">

            <div class="keahlian-card-heading">

                <div>
                    <h5>
                        Daftar Keahlian
                    </h5>

                    <p>
                        Daftar keahlian yang tersimpan di sistem.
                    </p>
                </div>

                <span class="keahlian-total">
                    Total: {{ $keahlian->total() }} data
                </span>

            </div>

            <div class="keahlian-table-wrap">

                <table class="keahlian-table">

                    <thead>
                        <tr>
                            <th width="65">No.</th>
                            <th>Nama Keahlian</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($keahlian as $item)

                            <tr>

                                <td class="keahlian-number">
                                    {{ $keahlian->firstItem() + $loop->index }}
                                </td>

                                <td class="keahlian-name">
                                    {{ $item->nama }}
                                </td>

                                <td>

                                    @if($item->status)

                                        <span class="keahlian-status keahlian-aktif">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="keahlian-status keahlian-nonaktif">
                                            Nonaktif
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <button
                                        type="button"
                                        class="keahlian-action keahlian-edit"
                                        onclick="editKeahlian(
                                            {{ $item->id }},
                                            {{ Js::from($item->nama) }},
                                            {{ $item->status ? 1 : 0 }}
                                        )"
                                    >
                                        Edit
                                    </button>

                                    <form
                                        action="{{ route('admin.keahlian.destroy', $item->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus keahlian ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="keahlian-action keahlian-delete"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="keahlian-empty">
                                    Belum ada data keahlian.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="keahlian-pagination">

                <div class="keahlian-pagination-info">

                    Menampilkan
                    <strong>{{ $keahlian->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $keahlian->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $keahlian->total() }}</strong>
                    data keahlian

                </div>

                <div class="d-flex align-items-center"
                     style="gap: 7px;">

                    @if($keahlian->onFirstPage())

                        <span class="keahlian-page-disabled">
                            ‹ Sebelumnya
                        </span>

                    @else

                        <a
                            href="{{ $keahlian->previousPageUrl() }}"
                            class="keahlian-page-link"
                        >
                            ‹ Sebelumnya
                        </a>

                    @endif

                    <span class="keahlian-page-number">
                        {{ $keahlian->currentPage() }}
                        / {{ $keahlian->lastPage() }}
                    </span>

                    @if($keahlian->hasMorePages())

                        <a
                            href="{{ $keahlian->nextPageUrl() }}"
                            class="keahlian-page-link"
                        >
                            Selanjutnya ›
                        </a>

                    @else

                        <span class="keahlian-page-disabled">
                            Selanjutnya ›
                        </span>

                    @endif

                </div>

            </div>

        </div>

        {{-- FORM EDIT --}}
        <div
            class="keahlian-card"
            id="formEditKeahlian"
            style="display:none;"
        >

            <div class="keahlian-card-heading">

                <div>
                    <h5>
                        Edit Keahlian
                    </h5>

                    <p>
                        Perbarui nama dan status keahlian.
                    </p>
                </div>

            </div>

            <form
                id="formKeahlianUpdate"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="keahlian-label">
                        Nama Keahlian
                    </label>

                    <input
                        type="text"
                        name="nama"
                        id="edit_nama_keahlian"
                        class="keahlian-input"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="keahlian-label">
                        Status
                    </label>

                    <select
                        name="status"
                        id="edit_status_keahlian"
                        class="keahlian-input"
                        required
                    >
                        <option value="1">
                            Aktif
                        </option>

                        <option value="0">
                            Nonaktif
                        </option>
                    </select>

                </div>

                <button
                    type="submit"
                    class="keahlian-btn keahlian-btn-primary"
                >
                    Simpan Perubahan
                </button>

                <button
                    type="button"
                    onclick="tutupEditKeahlian()"
                    class="keahlian-btn keahlian-btn-secondary"
                >
                    Batal
                </button>

            </form>

        </div>

    </div>

</div>

<script>

    function editKeahlian(id, nama, status) {

        document.getElementById('formEditKeahlian').style.display = 'block';

        document.getElementById('formKeahlianUpdate').action =
            "{{ url('/admin/keahlian') }}/" + id;

        document.getElementById('edit_nama_keahlian').value = nama;

        document.getElementById('edit_status_keahlian').value = status;

        document.getElementById('formEditKeahlian').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

    }

    function tutupEditKeahlian() {

        document.getElementById('formEditKeahlian').style.display = 'none';

    }

</script>

@endsection