@extends('layouts.admin')

@section('content')
<div class="pendidikan-page">

    <style>
        /* =========================================================
           DATA MASTER PENDIDIKAN
           TAMPILAN SAJA - LOGIKA TETAP
        ========================================================= */

        .pendidikan-page {
            padding: 24px 22px 40px;
            color: #e8f3ef;
            background:
                radial-gradient(circle at 85% 5%, rgba(52, 211, 153, .08), transparent 28%),
                radial-gradient(circle at 10% 85%, rgba(250, 204, 21, .05), transparent 25%);
            min-height: 100%;
        }

        /* =========================
           HEADER HALAMAN
        ========================= */

        .pendidikan-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 22px;
            padding: 22px 24px;
            border-radius: 18px;
            border: 1px solid rgba(52, 211, 153, .18);
            background:
                linear-gradient(135deg, #073b32 0%, #0a4b3f 55%, #06352e 100%);
            box-shadow:
                0 12px 30px rgba(0, 0, 0, .16),
                inset 0 1px 0 rgba(255, 255, 255, .05);
            position: relative;
            overflow: hidden;
        }

        .pendidikan-page-header::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(52, 211, 153, .07);
            right: -55px;
            top: -90px;
        }

        .pendidikan-page-header::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(250, 204, 21, .05);
            left: 45%;
            bottom: -80px;
        }

        .pendidikan-header-content {
            position: relative;
            z-index: 2;
        }

        .pendidikan-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #facc15;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 7px;
        }

        .pendidikan-kicker::before {
            content: "";
            width: 22px;
            height: 2px;
            background: #facc15;
            border-radius: 10px;
        }

        .pendidikan-title {
            font-size: 24px;
            line-height: 1.2;
            font-weight: 800;
            color: #ffffff;
            margin: 0 0 7px;
        }

        .pendidikan-subtitle {
            color: #b8d8cf;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        .pendidikan-back {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.14);
            background: rgba(255,255,255,.06);
            color: #f0fdf9;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s ease;
        }

        .pendidikan-back:hover {
            color: #ffffff;
            background: rgba(52, 211, 153, .14);
            border-color: rgba(52, 211, 153, .35);
            text-decoration: none;
            transform: translateY(-1px);
        }

        /* =========================
           ALERT
        ========================= */

        .pendidikan-alert {
            border-radius: 12px !important;
            padding: 13px 16px !important;
            margin-bottom: 18px;
            font-size: 13px;
            border: 1px solid transparent !important;
        }

        .pendidikan-alert.alert-success {
            background: rgba(34, 197, 94, .10);
            border-color: rgba(34, 197, 94, .25) !important;
            color: #166534;
        }

        .pendidikan-alert.alert-danger {
            background: rgba(239, 68, 68, .09);
            border-color: rgba(239, 68, 68, .22) !important;
            color: #991b1b;
        }

        /* =========================
           CARD
        ========================= */

        .pendidikan-card {
            background: linear-gradient(
                145deg,
                #ffffff 0%,
                #f8fcfa 100%
            );
            border: 1px solid #cddbd6;
            border-radius: 17px;
            padding: 23px;
            margin-bottom: 22px;
            box-shadow:
                0 8px 24px rgba(5, 50, 41, .08),
                0 2px 5px rgba(5, 50, 41, .04);
            overflow: hidden;
            position: relative;
        }

        .pendidikan-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(
                180deg,
                #34d399,
                #0f766e,
                #facc15
            );
        }

        .pendidikan-card-title {
            font-size: 17px;
            font-weight: 800;
            color: #123d35;
            margin: 0 0 6px;
        }

        .pendidikan-card-subtitle {
            color: #647b74;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
        }

        /* =========================
           FORM
        ========================= */

        .pendidikan-label {
            display: block;
            font-weight: 700;
            color: #27483f;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .pendidikan-input {
            border: 1px solid #bfcfc9;
            border-radius: 10px;
            padding: 11px 13px;
            width: 100%;
            outline: none;
            background: #ffffff;
            color: #183d35;
            font-size: 13px;
            transition: .2s ease;
            box-sizing: border-box;
        }

        .pendidikan-input:hover {
            border-color: #8eb2a7;
        }

        .pendidikan-input:focus {
            border-color: #159477;
            box-shadow: 0 0 0 3px rgba(21, 148, 119, .12);
        }

        .pendidikan-btn {
            border: none;
            border-radius: 10px;
            padding: 10px 17px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: .2s ease;
        }

        .pendidikan-btn-primary {
            background: linear-gradient(
                135deg,
                #059669,
                #047857
            );
            color: #ffffff;
            box-shadow: 0 5px 12px rgba(5, 150, 105, .18);
        }

        .pendidikan-btn-primary:hover {
            background: linear-gradient(
                135deg,
                #047857,
                #065f46
            );
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(5, 150, 105, .23);
        }

        .pendidikan-btn-secondary {
            background: #edf4f1;
            color: #31564c;
            border: 1px solid #cfddd8;
        }

        .pendidikan-btn-secondary:hover {
            background: #dfece7;
            color: #163f35;
            text-decoration: none;
        }

        /* =========================
           TOTAL BADGE
        ========================= */

        .pendidikan-total {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 20px;
            background: #e6f7f0;
            border: 1px solid #bce6d7;
            color: #08745c;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .pendidikan-total-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16,185,129,.12);
        }

        /* =========================
           TABLE
        ========================= */

        .pendidikan-table-wrap {
            overflow-x: auto;
            border: 1px solid #b9ccc5;
            border-radius: 12px;
            background: #ffffff;
        }

        .pendidikan-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 700px;
        }

        .pendidikan-table th {
            background: linear-gradient(
                135deg,
                #103f36,
                #0a5043
            );
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .45px;
            padding: 14px 14px;
            text-align: left;
            white-space: nowrap;
            border-right: 1px solid rgba(255,255,255,.12);
            border-bottom: 2px solid #0a3029;
        }

        .pendidikan-table th:last-child {
            border-right: none;
        }

        .pendidikan-table td {
            padding: 15px 14px;
            color: #29443d;
            font-size: 13px;
            border-right: 1px solid #d8e3df;
            border-bottom: 1px solid #d8e3df;
            vertical-align: middle;
            background: #ffffff;
        }

        .pendidikan-table td:last-child {
            border-right: none;
        }

        .pendidikan-table tbody tr:nth-child(even) td {
            background: #f4f9f7;
        }

        .pendidikan-table tbody tr:hover td {
            background: #eaf7f2;
        }

        .pendidikan-table tbody tr:last-child td {
            border-bottom: none;
        }

        .pendidikan-no {
            color: #58746b;
            font-weight: 800;
            width: 65px;
        }

        .pendidikan-name {
            color: #123d35 !important;
            font-weight: 800;
        }

        /* =========================
           STATUS
        ========================= */

        .pendidikan-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .pendidikan-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .pendidikan-aktif {
            background: #dcf8eb;
            border: 1px solid #b6e8d2;
            color: #08734f;
        }

        .pendidikan-aktif::before {
            background: #10b981;
        }

        .pendidikan-nonaktif {
            background: #fff0e9;
            border: 1px solid #f4cbb9;
            color: #b5471f;
        }

        .pendidikan-nonaktif::before {
            background: #f97316;
        }

        /* =========================
           ACTION
        ========================= */

        .pendidikan-action {
            border: 1px solid transparent;
            padding: 7px 11px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 800;
            transition: .18s ease;
        }

        .pendidikan-edit {
            background: #e8f2ff;
            border-color: #c5dcfa;
            color: #155ca8;
        }

        .pendidikan-edit:hover {
            background: #d7e9ff;
            border-color: #9fc6f5;
        }

        .pendidikan-delete {
            background: #fff0f0;
            border-color: #f4cccc;
            color: #bd3030;
        }

        .pendidikan-delete:hover {
            background: #ffe0e0;
            border-color: #efa7a7;
        }

        /* =========================
           EMPTY
        ========================= */

        .pendidikan-empty {
            text-align: center;
            padding: 35px 20px !important;
            color: #789089 !important;
            background: #f8fbfa !important;
        }

        .pendidikan-empty-icon {
            font-size: 27px;
            margin-bottom: 7px;
        }

        /* =========================
           PAGINATION
        ========================= */

        .pendidikan-pagination-info {
            font-size: 12px;
            color: #6d817a;
        }

        .pendidikan-pagination-info strong {
            color: #24483f;
        }

        .pendidikan-page-link,
        .pendidikan-page-disabled,
        .pendidikan-page-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 35px;
            padding: 7px 12px;
            border-radius: 9px;
            font-size: 11px;
            text-decoration: none;
            font-weight: 700;
        }

        .pendidikan-page-link {
            background: #e9f6f1;
            border: 1px solid #c5e1d7;
            color: #08745c;
        }

        .pendidikan-page-link:hover {
            background: #08745c;
            border-color: #08745c;
            color: #ffffff;
            text-decoration: none;
        }

        .pendidikan-page-disabled {
            background: #f0f3f2;
            border: 1px solid #dce3e0;
            color: #a0aaa6;
        }

        .pendidikan-page-number {
            background: #0b5144;
            border: 1px solid #0b5144;
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(11,81,68,.15);
        }

        /* =========================
           EDIT CARD
        ========================= */

        #formEditPendidikan {
            border-color: #b7d9cf;
            background:
                linear-gradient(
                    145deg,
                    #ffffff,
                    #f2faf7
                );
        }

        #formEditPendidikan .pendidikan-card-title {
            color: #0b5144;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 700px) {

            .pendidikan-page {
                padding: 16px 12px 30px;
            }

            .pendidikan-page-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 19px;
            }

            .pendidikan-title {
                font-size: 20px;
            }

            .pendidikan-card {
                padding: 18px;
            }

            .pendidikan-table th,
            .pendidikan-table td {
                padding: 12px 10px;
            }

            .pendidikan-pagination-info {
                width: 100%;
            }
        }
    </style>

    {{-- =========================================================
         HEADER HALAMAN
    ========================================================== --}}
    <div class="pendidikan-page-header">

        <div class="pendidikan-header-content">

            <div class="pendidikan-kicker">
                DATA MASTER
            </div>

            <h3 class="pendidikan-title">
                Data Pendidikan
            </h3>

            <p class="pendidikan-subtitle">
                Kelola daftar tingkat pendidikan pencari kerja.
            </p>

        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="pendidikan-back">
            ← Kembali ke Dashboard
        </a>

    </div>


    {{-- =========================================================
         PESAN BERHASIL
    ========================================================== --}}
    @if(session('success'))
        <div class="pendidikan-alert alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- =========================================================
         PESAN ERROR
    ========================================================== --}}
    @if(session('error'))
        <div class="pendidikan-alert alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    {{-- =========================================================
         VALIDASI
    ========================================================== --}}
    @if($errors->any())
        <div class="pendidikan-alert alert alert-danger">

            <strong>Periksa kembali data yang diisi:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- =========================================================
         FORM TAMBAH
    ========================================================== --}}
    <div class="pendidikan-card">

        <h5 class="pendidikan-card-title">
            Tambah Pendidikan
        </h5>

        <p class="pendidikan-card-subtitle mb-4">
            Masukkan nama pendidikan baru ke dalam data master.
        </p>

        <form action="{{ route('admin.pendidikan.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="pendidikan-label">
                    Nama Pendidikan
                </label>

                <input
                    type="text"
                    name="nama"
                    class="pendidikan-input"
                    placeholder="Contoh: SMA / SMK"
                    value="{{ old('nama') }}"
                    required
                >

            </div>

            <button
                type="submit"
                class="pendidikan-btn pendidikan-btn-primary"
            >
                + Tambah Pendidikan
            </button>

        </form>

    </div>


    {{-- =========================================================
         DAFTAR PENDIDIKAN
    ========================================================== --}}
    <div class="pendidikan-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4"
             style="gap: 12px;">

            <div>

                <h5 class="pendidikan-card-title">
                    Daftar Pendidikan
                </h5>

                <p class="pendidikan-card-subtitle">
                    Daftar pendidikan yang tersimpan di sistem.
                </p>

            </div>

            <span class="pendidikan-total">
                <span class="pendidikan-total-dot"></span>
                Total: {{ $pendidikan->total() }} data
            </span>

        </div>


        <div class="pendidikan-table-wrap">

            <table class="pendidikan-table">

                <thead>

                    <tr>

                        <th width="65">
                            No.
                        </th>

                        <th>
                            Nama Pendidikan
                        </th>

                        <th>
                            Status
                        </th>

                        <th width="170">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pendidikan as $item)

                        <tr>

                            <td class="pendidikan-no">
                                {{ $pendidikan->firstItem() + $loop->index }}
                            </td>

                            <td class="pendidikan-name">
                                {{ $item->nama }}
                            </td>

                            <td>

                                @if($item->status)

                                    <span class="pendidikan-status pendidikan-aktif">
                                        Aktif
                                    </span>

                                @else

                                    <span class="pendidikan-status pendidikan-nonaktif">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                            <td>

                                <button
                                    type="button"
                                    class="pendidikan-action pendidikan-edit"
                                    onclick="editPendidikan(
                                        {{ $item->id }},
                                        {{ Js::from($item->nama) }},
                                        {{ $item->status ? 1 : 0 }}
                                    )"
                                >
                                    Edit
                                </button>

                                <form
                                    action="{{ route('admin.pendidikan.destroy', $item->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus pendidikan ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="pendidikan-action pendidikan-delete"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="4"
                                class="pendidikan-empty"
                            >

                                <div class="pendidikan-empty-icon">
                                    ▣
                                </div>

                                <strong>
                                    Belum ada data pendidikan.
                                </strong>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}
        <div
            class="d-flex justify-content-between align-items-center flex-wrap mt-4"
            style="gap: 12px;"
        >

            <div class="pendidikan-pagination-info">

                Menampilkan
                <strong>{{ $pendidikan->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $pendidikan->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $pendidikan->total() }}</strong>
                data pendidikan

            </div>


            <div
                class="d-flex align-items-center"
                style="gap: 7px;"
            >

                @if($pendidikan->onFirstPage())

                    <span class="pendidikan-page-disabled">
                        ‹ Sebelumnya
                    </span>

                @else

                    <a
                        href="{{ $pendidikan->previousPageUrl() }}"
                        class="pendidikan-page-link"
                    >
                        ‹ Sebelumnya
                    </a>

                @endif


                <span class="pendidikan-page-number">

                    {{ $pendidikan->currentPage() }}
                    /
                    {{ $pendidikan->lastPage() }}

                </span>


                @if($pendidikan->hasMorePages())

                    <a
                        href="{{ $pendidikan->nextPageUrl() }}"
                        class="pendidikan-page-link"
                    >
                        Selanjutnya ›
                    </a>

                @else

                    <span class="pendidikan-page-disabled">
                        Selanjutnya ›
                    </span>

                @endif

            </div>

        </div>

    </div>


    {{-- =========================================================
         FORM EDIT
    ========================================================== --}}
    <div
        class="pendidikan-card"
        id="formEditPendidikan"
        style="display:none;"
    >

        <h5 class="pendidikan-card-title">
            Edit Pendidikan
        </h5>

        <p class="pendidikan-card-subtitle mb-4">
            Perbarui nama dan status pendidikan.
        </p>


        <form
            id="formPendidikanUpdate"
            method="POST"
        >

            @csrf
            @method('PUT')


            <div class="mb-3">

                <label class="pendidikan-label">
                    Nama Pendidikan
                </label>

                <input
                    type="text"
                    name="nama"
                    id="edit_nama_pendidikan"
                    class="pendidikan-input"
                    required
                >

            </div>


            <div class="mb-3">

                <label class="pendidikan-label">
                    Status Pendidikan
                </label>

                <select
                    name="status"
                    id="edit_status_pendidikan"
                    class="pendidikan-input"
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
                class="pendidikan-btn pendidikan-btn-primary"
            >
                Simpan Perubahan
            </button>


            <button
                type="button"
                onclick="tutupEditPendidikan()"
                class="pendidikan-btn pendidikan-btn-secondary"
            >
                Batal
            </button>

        </form>

    </div>

</div>


<script>
    function editPendidikan(id, nama, status) {

        document.getElementById('formEditPendidikan').style.display = 'block';

        document.getElementById('formPendidikanUpdate').action =
            "{{ url('/admin/pendidikan') }}/" + id;

        document.getElementById('edit_nama_pendidikan').value = nama;

        document.getElementById('edit_status_pendidikan').value = status;

        document.getElementById('formEditPendidikan').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function tutupEditPendidikan() {
        document.getElementById('formEditPendidikan').style.display = 'none';
    }
</script>

@endsection