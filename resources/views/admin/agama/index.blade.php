
@extends('layouts.admin')

@section('title', 'Data Agama - Sistem Informasi AK/I')
@section('page_heading', 'Data Agama')

@push('styles')
<style>
    .agama-page {
        padding: 24px;
    }

    .agama-hero {
        background: linear-gradient(120deg, #075d4d, #174d3b);
        border-radius: 17px;
        padding: 27px;
        color: white;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,.08);
    }

    .agama-hero::after {
        content: "";
        position: absolute;
        width: 135px;
        height: 135px;
        border-radius: 50%;
        background: rgba(180, 210, 100, .12);
        right: -35px;
        top: -55px;
    }

    .agama-hero h3 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
        color: white;
    }

    .agama-hero p {
        font-size: 13px;
        margin-bottom: 18px;
        color: #e0f5eb;
    }

    .agama-back {
        display: inline-block;
        padding: 8px 13px;
        color: white;
        text-decoration: none;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 9px;
        background: rgba(255,255,255,.09);
        font-size: 12px;
        font-weight: 600;
    }

    .agama-back:hover {
        color: white;
        background: rgba(255,255,255,.18);
        text-decoration: none;
    }

    .agama-card {
        background: #fff;
        border: 1px solid #d5e6df;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .agama-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #10b981, #facc15);
    }

    .agama-heading {
        font-size: 18px;
        font-weight: 800;
        color: #075c4c;
        margin-bottom: 4px;
    }

    .agama-subtitle {
        color: #718096;
        font-size: 12px;
        margin-bottom: 17px;
    }

    .agama-divider {
        border: 0;
        border-top: 1px solid #d8e8e1;
        margin: 12px 0 17px;
    }

    .agama-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 8px;
    }

    .agama-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbded5;
        border-radius: 9px;
        outline: none;
        color: #334155;
        background: #fff;
        font-size: 13px;
        transition: .2s;
    }

    .agama-input:focus {
        border-color: #10a879;
        box-shadow: 0 0 0 3px rgba(16,185,129,.10);
    }

    .agama-btn {
        border: none;
        padding: 9px 15px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .agama-btn-primary {
        background: #0da879;
        color: white;
        box-shadow: 0 4px 10px rgba(13,168,121,.15);
    }

    .agama-btn-primary:hover {
        background: #078b65;
        color: white;
    }

    .agama-btn-secondary {
        background: #e9f2ee;
        color: #426456;
    }

    .agama-btn-secondary:hover {
        background: #d7e8df;
        color: #075c4c;
    }

    .agama-total {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 20px;
        background: #e5f7ef;
        color: #07865f;
        border: 1px solid #b8e9d4;
        font-size: 11px;
        font-weight: 800;
    }

    .agama-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #c8ded5;
        border-radius: 10px;
    }

    .agama-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .agama-table thead th {
        background: #e1f1eb;
        color: #075c4c;
        padding: 14px 13px;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        border-right: 1px solid #c8ded5;
        border-bottom: 1px solid #c8ded5;
    }

    .agama-table tbody td {
        padding: 13px;
        color: #334155;
        font-size: 13px;
        border-right: 1px solid #d7e5df;
        border-bottom: 1px solid #d7e5df;
        vertical-align: middle;
    }

    .agama-table th:last-child,
    .agama-table td:last-child {
        border-right: none;
    }

    .agama-table tbody tr:last-child td {
        border-bottom: none;
    }

    .agama-table tbody tr:hover {
        background: #f3faf6;
    }

    .agama-status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .agama-aktif {
        background: #dcfce7;
        color: #15803d;
    }

    .agama-nonaktif {
        background: #ffedd5;
        color: #c2410c;
    }

    .agama-action {
        border: none;
        padding: 7px 11px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        margin: 2px;
    }

    .agama-edit {
        background: #e0f2fe;
        color: #0369a1;
    }

    .agama-edit:hover {
        background: #bae6fd;
    }

    .agama-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .agama-delete:hover {
        background: #fecaca;
    }

    .agama-alert {
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .agama-pagination {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .agama-page-link,
    .agama-page-disabled,
    .agama-page-number {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        text-decoration: none;
    }

    .agama-page-link {
        background: #e5f5ee;
        color: #07865f;
        font-weight: 700;
    }

    .agama-page-link:hover {
        background: #0da879;
        color: white;
        text-decoration: none;
    }

    .agama-page-disabled {
        background: #f1f5f3;
        color: #a0aaa5;
    }

    .agama-page-number {
        background: #0da879;
        color: white;
        font-weight: 800;
    }

    @media(max-width: 768px) {
        .agama-page {
            padding: 12px;
        }

        .agama-card {
            padding: 17px;
        }

        .agama-hero {
            padding: 22px;
        }

        .agama-hero h3 {
            font-size: 20px;
        }

        .agama-table {
            min-width: 600px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid agama-page">

    {{-- HEADER DATA AGAMA --}}
    <div class="agama-hero">
        <h3>Data Agama</h3>

        <p>
            Kelola daftar agama pencari kerja yang digunakan
            dalam sistem informasi AK/I.
        </p>

        <a href="{{ route('admin.dashboard') }}" class="agama-back">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="agama-alert alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="agama-alert alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDASI --}}
    @if($errors->any())
        <div class="agama-alert alert alert-danger">
            <strong>Periksa kembali data yang diisi:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM TAMBAH AGAMA --}}
    <div class="agama-card">

        <h5 class="agama-heading">
            Tambah Agama
        </h5>

        <p class="agama-subtitle">
            Masukkan nama agama baru ke dalam data master.
        </p>

        <hr class="agama-divider">

        <form action="{{ route('admin.agama.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="agama-label">
                    Nama Agama
                </label>

                <input
                    type="text"
                    name="nama"
                    class="agama-input"
                    placeholder="Contoh: Islam"
                    value="{{ old('nama') }}"
                    required
                >
            </div>

            <button type="submit" class="agama-btn agama-btn-primary">
                + Tambah Agama
            </button>
        </form>

    </div>

    {{-- DAFTAR AGAMA --}}
    <div class="agama-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

            <div>
                <h5 class="agama-heading">
                    Daftar Agama
                </h5>

                <p class="agama-subtitle mb-0">
                    Daftar agama yang tersimpan di sistem.
                </p>
            </div>

            <span class="agama-total mt-2">
                Total: {{ $agama->total() }} data
            </span>

        </div>

        <hr class="agama-divider">

        <div class="agama-table-wrap">

            <table class="agama-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Agama</th>
                        <th>Status</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($agama as $item)

                        <tr>
                            <td>
                                {{ $agama->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $item->nama }}</strong>
                            </td>

                            <td>
                                @if($item->status)
                                    <span class="agama-status agama-aktif">
                                        Aktif
                                    </span>
                                @else
                                    <span class="agama-status agama-nonaktif">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="agama-action agama-edit"
                                    onclick="editAgama(
                                        {{ $item->id }},
                                        {{ Js::from($item->nama) }},
                                        {{ $item->status ? 1 : 0 }}
                                    )"
                                >
                                    Edit
                                </button>

                                <form
                                    action="{{ route('admin.agama.destroy', $item->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus agama ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="agama-action agama-delete"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Belum ada data agama.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mt-4"
             style="gap: 12px;">

            <div style="font-size: 12px; color: #718096;">

                Menampilkan

                <strong>{{ $agama->firstItem() ?? 0 }}</strong>

                sampai

                <strong>{{ $agama->lastItem() ?? 0 }}</strong>

                dari

                <strong>{{ $agama->total() }}</strong>

                data agama

            </div>

            <div class="agama-pagination">

                @if($agama->onFirstPage())
                    <span class="agama-page-disabled">
                        ‹ Sebelumnya
                    </span>
                @else
                    <a href="{{ $agama->previousPageUrl() }}"
                       class="agama-page-link">
                        ‹ Sebelumnya
                    </a>
                @endif

                <span class="agama-page-number">
                    {{ $agama->currentPage() }}
                    / {{ $agama->lastPage() }}
                </span>

                @if($agama->hasMorePages())
                    <a href="{{ $agama->nextPageUrl() }}"
                       class="agama-page-link">
                        Selanjutnya ›
                    </a>
                @else
                    <span class="agama-page-disabled">
                        Selanjutnya ›
                    </span>
                @endif

            </div>

        </div>

    </div>

    {{-- FORM EDIT AGAMA --}}
    <div class="agama-card"
         id="formEditAgama"
         style="display:none;">

        <h5 class="agama-heading">
            Edit Agama
        </h5>

        <p class="agama-subtitle">
            Perbarui nama dan status agama.
        </p>

        <hr class="agama-divider">

        <form id="formAgamaUpdate" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="agama-label">
                    Nama Agama
                </label>

                <input
                    type="text"
                    name="nama"
                    id="edit_nama_agama"
                    class="agama-input"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="agama-label">
                    Status
                </label>

                <select
                    name="status"
                    id="edit_status_agama"
                    class="agama-input"
                    required
                >
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>

            </div>

            <div class="d-flex flex-wrap" style="gap: 10px;">

                <button type="submit" class="agama-btn agama-btn-primary">
                    Simpan Perubahan
                </button>

                <button
                    type="button"
                    onclick="tutupEditAgama()"
                    class="agama-btn agama-btn-secondary"
                >
                    Batal
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function editAgama(id, nama, status) {

        document.getElementById('formEditAgama').style.display = 'block';

        document.getElementById('formAgamaUpdate').action =
            "{{ url('/admin/agama') }}/" + id;

        document.getElementById('edit_nama_agama').value = nama;

        document.getElementById('edit_status_agama').value = status;

        document.getElementById('formEditAgama').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function tutupEditAgama() {
        document.getElementById('formEditAgama').style.display = 'none';
    }
</script>

@endsection
