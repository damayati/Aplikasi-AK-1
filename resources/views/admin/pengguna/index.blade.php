
@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Sistem Informasi AK/I')
@section('page_heading', 'Kelola Pengguna')

@push('styles')
<style>
.user-page {
    padding: 15px 5px 35px;
    background:
        radial-gradient(circle at 5% 5%, rgba(16,130,92,.08), transparent 28%),
        radial-gradient(circle at 95% 90%, rgba(218,177,76,.10), transparent 28%);
    border-radius: 18px;
}

.user-card {
    background: #f7faf6;
    border: 1px solid #cbded1;
    border-radius: 19px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(18,67,48,.12);
    margin-bottom: 25px;
    position: relative;
}

.user-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg,#07835f,#24bd87,#e6c65c,#07835f);
    z-index: 2;
}

.user-card-header {
    padding: 25px 28px;
    background:
        radial-gradient(circle at 95% 0%, rgba(220,185,85,.18), transparent 30%),
        linear-gradient(135deg,#063e35,#075c4c 60%,#087052);
    border-bottom: 3px solid #c8a94f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.user-card-header h2 {
    margin: 0;
    color: #f5d879;
    font-size: 22px;
    font-weight: 900;
}

.user-card-header p {
    margin: 7px 0 0;
    color: #c8e9d9;
    font-size: 13px;
}

.user-add-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    background: linear-gradient(135deg,#f1d276,#d7ad43);
    color: #294b37;
    border-radius: 9px;
    border: 0;
    border-bottom: 3px solid #98752c;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.user-add-btn:hover {
    transform: translateY(-2px);
    color: #294b37;
    background: #ffe49a;
}

.user-summary {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    padding: 19px 25px;
    background: #edf5ee;
    border-bottom: 1px solid #dce9df;
}

.user-summary-box {
    background: white;
    border: 1px solid #d6e6d9;
    border-radius: 11px;
    padding: 12px 19px;
    min-width: 140px;
    box-shadow: 0 3px 10px rgba(23,70,49,.04);
}

.user-summary-label {
    display: block;
    color: #829489;
    font-size: 11px;
    margin-bottom: 5px;
    font-weight: 600;
}

.user-summary-value {
    display: block;
    color: #075c4c;
    font-size: 20px;
    font-weight: 900;
}

.user-table-wrapper {
    width: 100%;
    overflow-x: auto;
    padding: 20px 22px;
}

.user-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: white;
    border: 1px solid #d8e7dc;
    border-radius: 12px;
    overflow: hidden;
}

.user-table th {
    background: linear-gradient(135deg,#e0f1e8,#d5eae0);
    color: #075c4c;
    font-size: 12px;
    font-weight: 800;
    text-align: left;
    padding: 16px 18px;
    white-space: nowrap;
    border-bottom: 2px solid #c5dfce;
}

.user-table td {
    padding: 16px 18px;
    border-bottom: 1px solid #edf2ed;
    font-size: 13px;
    color: #52685b;
    white-space: nowrap;
    background: white;
}

.user-table tbody tr:hover td {
    background: #f1f8f2;
}

.user-table tbody tr:last-child td {
    border-bottom: none;
}

.user-name {
    color: #075c4c;
    font-weight: 800;
}

.user-number {
    color: #829489;
    font-weight: 700;
}

.role-badge {
    display: inline-block;
    padding: 6px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
}

.role-admin {
    background: #e2efff;
    border: 1px solid #c3dcfb;
    color: #2865a8;
}

.role-petugas {
    background: #dff5e9;
    border: 1px solid #bde8d0;
    color: #08764f;
}

.user-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.user-btn {
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 11.5px;
    font-weight: 800;
    border: none;
    cursor: pointer;
    transition: .2s;
}

.user-btn:hover {
    transform: translateY(-2px);
}

.user-btn-edit {
    background: linear-gradient(135deg,#f2ca65,#d6a532);
    color: #463719;
    border-bottom: 3px solid #9a7223;
}

.user-btn-delete {
    background: linear-gradient(135deg,#ed7770,#c9433c);
    color: white;
    border-bottom: 3px solid #922f2a;
}

.user-current {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 20px;
    background: #e5f2e9;
    border: 1px solid #cce3d2;
    color: #337453;
    font-size: 10.5px;
    font-weight: 800;
}

.user-empty {
    padding: 45px 20px !important;
    text-align: center;
    color: #829489 !important;
}

.user-alert {
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
}

.user-alert-success {
    background: #e4f5e9;
    border: 1px solid #c3e7ce;
    color: #207044;
}

.user-alert-error {
    background: #fff0ed;
    border: 1px solid #f2c9c2;
    color: #a52c2c;
}

.user-info {
    padding: 20px 25px;
    background:
        radial-gradient(circle at 100% 0%,rgba(220,185,85,.13),transparent 35%),
        #edf5ee;
    border-top: 1px solid #d5e5d8;
    color: #607b6b;
    font-size: 12px;
    line-height: 1.9;
}

/* MODAL */
.user-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(5,25,20,.65);
    backdrop-filter: blur(5px);
    justify-content: center;
    align-items: center;
    padding: 20px;
    overflow-y: auto;
}

.user-modal.show {
    display: flex;
}

.user-modal-box {
    width: 100%;
    max-width: 480px;
    background: #fff;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 18px 55px rgba(0,0,0,.28);
    animation: modalOpen .25s ease;
    margin: auto;
}

@keyframes modalOpen {
    from {
        opacity: 0;
        transform: translateY(-18px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.user-modal-header {
    padding: 17px 20px;
    background: linear-gradient(135deg,#063e35,#087052);
    border-bottom: 3px solid #d7b44f;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.user-modal-header h3 {
    margin: 0;
    color: #f5d879;
    font-size: 19px;
    font-weight: 900;
}

.user-modal-close {
    background: transparent;
    border: none;
    color: white;
    font-size: 25px;
    cursor: pointer;
    line-height: 1;
}

.user-modal-body {
    padding: 24px;
    background:
        radial-gradient(circle at 100% 0%,rgba(220,185,85,.08),transparent 35%),
        #fff;
}

.user-form-group {
    margin-bottom: 17px;
}

.user-form-group label {
    display: block;
    margin-bottom: 8px;
    color: #294b3b;
    font-size: 13px;
    font-weight: 800;
}

.user-form-group input,
.user-form-group select {
    width: 100%;
    height: 43px;
    padding: 10px 13px;
    border: 1px solid #cbded1;
    border-radius: 9px;
    background: #fbfdfb;
    color: #334b3e;
    font-size: 13px;
    outline: none;
    transition: .2s;
}

.user-form-group input:focus,
.user-form-group select:focus {
    border-color: #07835f;
    box-shadow: 0 0 0 3px rgba(7,131,95,.10);
    background: white;
}

.user-form-group input::placeholder {
    color: #a0ada4;
}

.user-form-info {
    padding: 12px 14px;
    border-radius: 9px;
    background: #edf6ef;
    border: 1px solid #d5e8d9;
    color: #52745d;
    font-size: 12px;
    margin-bottom: 20px;
    line-height: 1.6;
}

.user-form-error {
    color: #c0392b;
    font-size: 11px;
    margin-top: 5px;
}

.user-modal-footer {
    padding: 16px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid #e5eee7;
    background: #fafcf9;
}

.user-modal-btn {
    padding: 10px 17px;
    border: none;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.user-modal-btn:hover {
    transform: translateY(-2px);
}

.user-btn-cancel {
    background: #e8eee9;
    color: #52685b;
}

.user-btn-save {
    background: linear-gradient(135deg,#07835f,#075c4c);
    color: white;
    box-shadow: 0 4px 10px rgba(7,92,76,.18);
}

.user-btn-save:hover {
    color: white;
    background: #064b3e;
}

@media(max-width:700px) {
    .user-card-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 22px;
    }

    .user-summary {
        padding: 15px;
    }

    .user-table-wrapper {
        padding: 12px;
    }

    .user-table th,
    .user-table td {
        padding: 12px 14px;
    }

    .user-actions {
        flex-direction: column;
        align-items: flex-start;
    }

    .user-modal-body {
        padding: 18px;
    }
}
</style>
@endpush

@section('content')

<div class="user-page">

    @if(session('success'))
        <div class="user-alert user-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="user-alert user-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="user-alert user-alert-error">
            Periksa kembali data yang dimasukkan. Ada bagian yang belum sesuai.
        </div>
    @endif

    <section class="user-card">

        <div class="user-card-header">
            <div>
                <h2>✦ Daftar Pengguna</h2>
                <p>Kelola akun Admin dan Petugas sistem AK/I.</p>
            </div>

            <button type="button" class="user-add-btn" onclick="openAddModal()">
                + Tambah Pengguna
            </button>
        </div>

        <div class="user-summary">

            <div class="user-summary-box">
                <span class="user-summary-label">Total Pengguna</span>
                <span class="user-summary-value">{{ $pengguna->count() }}</span>
            </div>

            <div class="user-summary-box">
                <span class="user-summary-label">Administrator</span>
                <span class="user-summary-value">
                    {{ $pengguna->where('role','admin')->count() }}
                </span>
            </div>

            <div class="user-summary-box">
                <span class="user-summary-label">Petugas</span>
                <span class="user-summary-value">
                    {{ $pengguna->where('role','petugas')->count() }}
                </span>
            </div>

        </div>

        <div class="user-table-wrapper">
            <table class="user-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengguna as $item)

                        <tr>
                            <td>
                                <span class="user-number">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            <td>
                                <span class="user-name">
                                    {{ $item->name }}
                                </span>
                            </td>

                            <td>
                                @if($item->role === 'admin')
                                    <span class="role-badge role-admin">
                                        Admin
                                    </span>
                                @else
                                    <span class="role-badge role-petugas">
                                        Petugas
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="user-actions">

                                    <button
                                        type="button"
                                        class="user-btn user-btn-edit"
                                        onclick="openEditModal(
                                            {{ $item->id }},
                                            {{ Js::from($item->name) }},
                                            {{ Js::from($item->role) }},
                                            {{ Js::from(route('admin.pengguna.update', $item->id)) }}
                                        )">
                                        ✎ Edit
                                    </button>

                                    @if(auth()->id() !== $item->id)

                                        <form
                                            action="{{ route('admin.pengguna.destroy',$item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="user-btn user-btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    @else

                                        <span class="user-current">
                                            Akun Saat Ini
                                        </span>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="user-empty">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="user-info">
            <strong>✦ Informasi Pengguna</strong>
            <br>
            Admin dapat mengelola akun pengguna dan menentukan
            role <strong>Admin</strong> atau <strong>Petugas</strong>.
            <br>
            Password pengguna tersimpan secara aman dan tidak ditampilkan
            pada halaman ini.
        </div>

    </section>
</div>

{{-- MODAL TAMBAH PENGGUNA --}}
<div class="user-modal" id="addUserModal">

    <div class="user-modal-box">

        <div class="user-modal-header">
            <h3>✦ Tambah Pengguna</h3>
            <button type="button" class="user-modal-close"
                onclick="closeModal('addUserModal')">&times;</button>
        </div>

        <form action="{{ route('admin.pengguna.store') }}" method="POST">

            @csrf

            <div class="user-modal-body">

                <div class="user-form-info">
                    Buat akun baru untuk administrator atau petugas
                    pada sistem informasi AK/I.
                </div>

                <div class="user-form-group">
                    <label for="add_name">Nama Pengguna</label>
                    <input
                        type="text"
                        id="add_name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama pengguna"
                        required>

                    @error('name')
                        <div class="user-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="user-form-group">
                    <label for="add_role">Role</label>
                    <select id="add_role" name="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>
                            Petugas
                        </option>
                    </select>

                    @error('role')
                        <div class="user-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="user-form-group">
                    <label for="add_password">Password</label>
                    <input
                        type="password"
                        id="add_password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required>

                    @error('password')
                        <div class="user-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="user-form-group">
                    <label for="add_password_confirmation">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        id="add_password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required>
                </div>

            </div>

            <div class="user-modal-footer">
                <button type="button" class="user-modal-btn user-btn-cancel"
                    onclick="closeModal('addUserModal')">
                    Batal
                </button>

                <button type="submit" class="user-modal-btn user-btn-save">
                    Simpan Pengguna
                </button>
            </div>

        </form>
    </div>
</div>

{{-- MODAL EDIT PENGGUNA --}}
<div class="user-modal" id="editUserModal">

    <div class="user-modal-box">

        <div class="user-modal-header">
            <h3>✦ Edit Pengguna</h3>
            <button type="button" class="user-modal-close"
                onclick="closeModal('editUserModal')">&times;</button>
        </div>

        <form id="editUserForm" method="POST">

            @csrf
            @method('PUT')

            <div class="user-modal-body">

                <div class="user-form-info">
                    Perbarui informasi akun pengguna.
                    Kosongkan password jika tidak ingin mengubahnya.
                </div>

                <div class="user-form-group">
                    <label for="edit_name">Nama Pengguna</label>
                    <input
                        type="text"
                        id="edit_name"
                        name="name"
                        placeholder="Masukkan nama pengguna"
                        required>

                    @error('name')
                        <div class="user-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="user-form-group">
                    <label for="edit_role">Role</label>
                    <select id="edit_role" name="role" required>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                    </select>

                    @error('role')
                        <div class="user-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="user-form-group">
                    <label for="edit_password">Password Baru</label>
                    <input
                        type="password"
                        id="edit_password"
                        name="password"
                        placeholder="Kosongkan jika tidak diubah">

                    @error('password')
                        <div class="user-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="user-form-group">
                    <label for="edit_password_confirmation">
                        Konfirmasi Password Baru
                    </label>
                    <input
                        type="password"
                        id="edit_password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru">
                </div>

            </div>

            <div class="user-modal-footer">

                <button type="button" class="user-modal-btn user-btn-cancel"
                    onclick="closeModal('editUserModal')">
                    Batal
                </button>

                <button type="submit" class="user-modal-btn user-btn-save">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addUserModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function openEditModal(id, name, role, updateUrl) {

    document.getElementById('editUserForm').action = updateUrl;

    document.getElementById('edit_name').value = name;
    document.getElementById('edit_role').value = role;

    document.getElementById('edit_password').value = '';
    document.getElementById('edit_password_confirmation').value = '';

    document.getElementById('editUserModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('show');
    document.body.style.overflow = '';
}

// Tutup modal jika klik bagian luar
document.querySelectorAll('.user-modal').forEach(function(modal) {
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });
});

// Tutup modal dengan tombol Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.user-modal').forEach(function(modal) {
            modal.classList.remove('show');
        });
        document.body.style.overflow = '';
    }
});

// Buka kembali modal jika validasi Laravel gagal
@if($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        @if(old('_method') === 'PUT')
            document.getElementById('editUserModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        @else
            document.getElementById('addUserModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        @endif
    });
@endif
</script>

@endsection