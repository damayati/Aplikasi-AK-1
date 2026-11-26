<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna - AK/I</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 230px;
            background: #111827;
            color: white;
            padding: 24px 16px;
            flex-shrink: 0;
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-title {
            font-size: 24px;
            font-weight: bold;
        }

        .brand-subtitle {
            font-size: 12px;
            color: #cbd5e1;
            margin-top: 5px;
        }

        .menu-title {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            margin: 22px 10px 8px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #e5e7eb;
            padding: 11px 12px;
            border-radius: 7px;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .menu a:hover {
            background: #1f2937;
        }

        .menu a.active {
            background: #2563eb;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 28px;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: bold;
        }

        .admin {
            font-size: 14px;
            color: #475569;
        }

        .content {
            padding: 30px;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            max-width: 700px;
        }

        .card-header {
            padding: 22px 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-header h2 {
            margin: 0;
            font-size: 20px;
        }

        .card-body {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #374151;
        }

        input,
        select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
        }

        .error {
            margin-top: 6px;
            color: #dc2626;
            font-size: 13px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        .info {
            background: #eff6ff;
            color: #1e40af;
            padding: 13px 15px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-title">
                AK/I
            </div>

            <div class="brand-subtitle">
                Sistem Informasi Pendaftaran
            </div>
        </div>

        <div class="menu">

            <div class="menu-title">
                Utama
            </div>

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>


            <div class="menu-title">
                Pendaftaran
            </div>

            <a href="{{ route('admin.pendaftar.index') }}">
                Semua Pendaftar
            </a>

            <a href="{{ route('admin.pendaftar.menunggu') }}">
                Menunggu Verifikasi
            </a>

            <a href="{{ route('admin.pendaftar.perbaikan') }}">
                Perlu Perbaikan
            </a>

            <a href="{{ route('admin.pendaftar.ditolak') }}">
                Ditolak
            </a>


            <div class="menu-title">
                Penerbitan AK/I
            </div>

            <a href="{{ route('admin.pendaftar.menungguPenerbitan') }}">
                Menunggu Penerbitan
            </a>

            <a href="{{ route('admin.pendaftar.terbit') }}">
                AK/I Terbit
            </a>


            <div class="menu-title">
                Laporan
            </div>

            <a href="{{ route('admin.laporan.index') }}">
                Laporan Pendaftaran
            </a>

            <a href="{{ route('admin.laporan-aki.index') }}">
                Laporan AK/I
            </a>


            <div class="menu-title">
                Data Master
            </div>

            <a href="{{ route('admin.pendidikan.index') }}">
                Pendidikan
            </a>

            <a href="{{ route('admin.jurusan.index') }}">
                Jurusan
            </a>

            <a href="{{ route('admin.keahlian.index') }}">
                Keahlian
            </a>

            <a href="{{ route('admin.agama.index') }}">
                Agama
            </a>


            <div class="menu-title">
                Sistem
            </div>

            <a href="{{ route('admin.pengguna.index') }}"
               class="active">
                Kelola Pengguna
            </a>

            <a href="{{ route('admin.profil.index') }}">
                Profil Admin
            </a>

            <a href="{{ route('admin.log-aktivitas.index') }}">
                Log Aktivitas
            </a>


            <form action="{{ route('logout') }}"
                  method="POST"
                  style="margin-top: 8px;">

                @csrf

                <button
                    type="submit"
                    style="
                        width:100%;
                        text-align:left;
                        background:none;
                        border:none;
                        color:#e5e7eb;
                        padding:11px 12px;
                        border-radius:7px;
                        cursor:pointer;
                        font-size:14px;
                    "
                >
                    Logout
                </button>

            </form>

        </div>

    </aside>


    <main class="main">

        <header class="topbar">

            <div class="topbar-title">
                Tambah Pengguna
            </div>

            <div class="admin">
                {{ auth()->user()->name }}
            </div>

        </header>


        <section class="content">

            <div class="card">

                <div class="card-header">

                    <h2>
                        Tambah Pengguna Baru
                    </h2>

                </div>


                <div class="card-body">

                    <div class="info">
                        Buat akun untuk Admin atau Petugas. Pengguna akan login menggunakan nama dan password.
                    </div>


                    <form
                        action="{{ route('admin.pengguna.store') }}"
                        method="POST"
                    >

                        @csrf


                        <div class="form-group">

                            <label for="name">
                                Nama Pengguna
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama pengguna"
                                required
                            >

                            @error('name')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="form-group">

                            <label for="role">
                                Role
                            </label>

                            <select
                                id="role"
                                name="role"
                                required
                            >

                                <option value="">
                                    -- Pilih Role --
                                </option>

                                <option
                                    value="admin"
                                    {{ old('role') === 'admin' ? 'selected' : '' }}
                                >
                                    Admin
                                </option>

                                <option
                                    value="petugas"
                                    {{ old('role') === 'petugas' ? 'selected' : '' }}
                                >
                                    Petugas
                                </option>

                            </select>

                            @error('role')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="form-group">

                            <label for="password">
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                            >

                            @error('password')
                                <div class="error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="form-group">

                            <label for="password_confirmation">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                required
                            >

                        </div>


                        <div class="button-group">

                            <a
                                href="{{ route('admin.pengguna.index') }}"
                                class="btn btn-secondary"
                            >
                                Kembali
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Simpan Pengguna
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>