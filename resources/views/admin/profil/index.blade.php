
@extends('layouts.admin')

@section('title', 'Profil Admin - Sistem Informasi AK/I')
@section('page_heading', 'Profil Admin')

@push('styles')
<style>
    /* LATAR HALAMAN */
    .profil-page {
        max-width: 1080px;
        margin: 0 auto;
        padding: 30px 24px 50px;
        background:
            radial-gradient(circle at 5% 5%, rgba(16,130,92,.09), transparent 28%),
            radial-gradient(circle at 95% 90%, rgba(218,177,76,.12), transparent 28%),
            linear-gradient(145deg, #edf4ef, #e7f0e9);
        border-radius: 20px;
    }

    /* JUDUL */
    .profil-heading {
        text-align: center;
        margin-bottom: 30px;
        padding: 15px 10px;
    }

    .profil-heading h2 {
        font-size: 32px;
        font-weight: 900;
        color: #075c4c;
        margin-bottom: 9px;
        letter-spacing: .5px;
    }

    .profil-heading p {
        color: #667d70;
        font-size: 14px;
        margin: 0;
    }

    /* PESAN */
    .profil-alert {
        padding: 14px 18px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .profil-success {
        background: #e1f5e9;
        color: #176b45;
        border: 1px solid #b8dfc6;
    }

    .profil-danger {
        background: #fff0ed;
        color: #a52c2c;
        border: 1px solid #f2c9c2;
    }

    /* CARD UTAMA */
    .profil-card {
        background: #f8faf7;
        border: 1px solid #cbded1;
        border-radius: 21px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(18,67,48,.12);
        position: relative;
    }

    .profil-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(
            90deg,
            #07835f,
            #24bd87,
            #e6c65c,
            #07835f
        );
        z-index: 2;
    }

    /* HEADER IDENTITAS */
    .profil-header {
        text-align: center;
        padding: 45px 25px 38px;
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 10% 20%, rgba(255,255,255,.09) 0 2px, transparent 3px),
            radial-gradient(circle at 85% 75%, rgba(255,255,255,.08) 0 3px, transparent 4px),
            radial-gradient(ellipse at 100% 0%, rgba(215,181,83,.22), transparent 35%),
            linear-gradient(135deg, #063e35, #075c4c 55%, #087052);
        border-bottom: 3px solid #c8a94f;
    }

    .profil-header::before,
    .profil-header::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(235,207,128,.22);
        border-radius: 50%;
        pointer-events: none;
    }

    .profil-header::before {
        width: 260px;
        height: 260px;
        top: -155px;
        left: -65px;
        box-shadow:
            0 0 0 20px rgba(255,255,255,.025),
            0 0 0 42px rgba(255,255,255,.025);
    }

    .profil-header::after {
        width: 220px;
        height: 220px;
        bottom: -155px;
        right: -55px;
        box-shadow:
            0 0 0 20px rgba(255,255,255,.025),
            0 0 0 42px rgba(255,255,255,.025);
    }

    /* FOTO PROFIL */
    .profil-avatar {
        width: 150px;
        height: 150px;
        margin: 0 auto 19px;
        border-radius: 50%;
        overflow: hidden;
        background: linear-gradient(135deg, #d9b85e, #fff0bd);
        color: #075c4c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 55px;
        font-weight: 800;
        border: 5px solid #f6e6b5;
        box-shadow:
            0 0 0 7px rgba(255,255,255,.12),
            0 9px 25px rgba(0,0,0,.25);
        position: relative;
        z-index: 1;
    }

    .profil-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profil-header h3 {
        font-size: 27px;
        font-weight: 900;
        color: #fff;
        margin: 0 0 11px;
        position: relative;
        z-index: 1;
    }

    .profil-role {
        display: inline-block;
        background: linear-gradient(135deg, #f3d77e, #d9b54f);
        color: #234b37;
        padding: 8px 22px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid rgba(255,255,255,.5);
        position: relative;
        z-index: 1;
    }

    .profil-header-text {
        margin-top: 14px;
        font-size: 12px;
        color: #d0e9db;
        position: relative;
        z-index: 1;
    }

    /* BAGIAN FORM */
    .profil-body {
        padding: 35px;
        background:
            radial-gradient(circle at 100% 0%, rgba(221,197,133,.10), transparent 28%),
            #f1f5ef;
    }

    /* PANEL INFORMASI */
    .profil-section {
        background: #fff;
        padding: 25px;
        border: 1px solid #dce8de;
        border-radius: 15px;
        margin-bottom: 22px;
        box-shadow: 0 4px 14px rgba(23,70,49,.045);
        position: relative;
    }

    .profil-section::before {
        content: "";
        position: absolute;
        left: 0;
        top: 18px;
        bottom: 18px;
        width: 4px;
        border-radius: 5px;
        background: linear-gradient(#0a9870, #d7b34f);
    }

    .profil-section-title {
        font-size: 19px;
        font-weight: 900;
        color: #075c4c;
        margin-bottom: 8px;
    }

    .profil-description {
        font-size: 13px;
        color: #788c7f;
        margin-bottom: 24px;
        line-height: 1.7;
    }

    /* INPUT */
    .profil-form-group {
        margin-bottom: 22px;
    }

    .profil-label {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: #355346;
        margin-bottom: 9px;
    }

    .profil-input {
        width: 100%;
        height: 48px;
        border: 1px solid #d4e2d7;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 13px;
        color: #334b3e;
        background: #fbfdfb;
        outline: none;
        transition: .2s;
    }

    .profil-input:focus {
        border-color: #0da879;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(16,185,129,.11);
    }

    .profil-file {
        width: 100%;
        padding: 12px;
        border: 1px solid #d4e2d7;
        border-radius: 10px;
        background: #fbfdfb;
        font-size: 13px;
        color: #52665c;
    }

    .profil-file:focus {
        border-color: #10a879;
        outline: none;
    }

    .profil-help {
        display: block;
        color: #899a91;
        font-size: 12px;
        margin-top: 8px;
    }

    /* PREVIEW FOTO */
    .profil-photo-preview {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 12px;
        margin-top: 13px;
        background: #f1f8f3;
        border: 1px solid #dcebe0;
        border-radius: 11px;
    }

    .profil-photo-preview img {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid white;
        box-shadow: 0 2px 7px rgba(0,0,0,.08);
    }

    .profil-photo-preview span {
        font-size: 12px;
        font-weight: 600;
        color: #658174;
    }

    /* PEMBATAS */
    .profil-divider {
        border: 0;
        border-top: 1px solid #d8e6dc;
        margin: 30px 0;
    }

    /* INFORMASI KEAMANAN */
    .profil-security-info {
        background: linear-gradient(120deg, #e7f4eb, #f6f4e9);
        border: 1px solid #d8e7d6;
        padding: 16px 18px;
        border-radius: 11px;
        margin-bottom: 23px;
        color: #38765b;
        font-size: 12px;
        line-height: 1.8;
    }

    /* TOMBOL SIMPAN */
    .profil-button {
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #07835f, #12b782);
        color: white;
        padding: 14px 26px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 5px 14px rgba(13,168,121,.20);
        transition: .2s;
    }

    .profil-button:hover {
        background: linear-gradient(135deg, #066b4e, #099b70);
        transform: translateY(-2px);
        color: white;
    }

    /* RESPONSIVE */
    @media(max-width: 600px) {
        .profil-page {
            padding: 18px 10px 30px;
        }

        .profil-heading h2 {
            font-size: 25px;
        }

        .profil-header {
            padding: 35px 15px;
        }

        .profil-avatar {
            width: 120px;
            height: 120px;
        }

        .profil-header h3 {
            font-size: 23px;
        }

        .profil-body {
            padding: 18px;
        }

        .profil-section {
            padding: 20px 17px;
        }

        .profil-section-title {
            font-size: 17px;
        }

        .profil-button {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="profil-page">

    {{-- JUDUL HALAMAN --}}
    <div class="profil-heading">
        <h2>Profil Admin</h2>
        <p>Kelola informasi profil dan keamanan akun administrator.</p>
    </div>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="profil-alert profil-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if($errors->any())
        <div class="profil-alert profil-danger">
            <strong>Periksa kembali data berikut:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profil-card">

        {{-- IDENTITAS ADMIN --}}
        <div class="profil-header">

            <div class="profil-avatar">

                @if(!empty($admin->foto))
                    <img
                        src="{{ asset('storage/' . $admin->foto) }}"
                        alt="Foto Profil {{ $admin->name }}"
                    >
                @else
                    {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                @endif

            </div>

            <h3>{{ $admin->name }}</h3>

            <span class="profil-role">
                {{ ucfirst($admin->role ?? 'Administrator') }}
            </span>

            <div class="profil-header-text">
                Informasi akun administrator
            </div>

        </div>

        {{-- BAGIAN FORM --}}
        <div class="profil-body">

            <form action="{{ route('admin.profil.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- INFORMASI PROFIL --}}
                <div class="profil-section">

                    <h4 class="profil-section-title">
                        ✦ Informasi Profil
                    </h4>

                    <p class="profil-description">
                        Perbarui foto dan nama yang ditampilkan
                        pada akun administrator.
                    </p>

                    {{-- FOTO --}}
                    <div class="profil-form-group">

                        <label class="profil-label">
                            Foto Profil
                        </label>

                        <input
                            type="file"
                            name="foto"
                            class="profil-file"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        <small class="profil-help">
                            Format JPG, JPEG, PNG, atau WEBP.
                            Ukuran maksimal 2 MB.
                        </small>

                        @if(!empty($admin->foto))
                            <div class="profil-photo-preview">

                                <img
                                    src="{{ asset('storage/' . $admin->foto) }}"
                                    alt="Foto Profil"
                                >

                                <span>
                                    Foto profil saat ini
                                </span>

                            </div>
                        @endif

                    </div>

                    {{-- NAMA ADMIN --}}
                    <div class="profil-form-group">

                        <label class="profil-label">
                            Nama Admin
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="profil-input"
                            value="{{ old('name', $admin->name) }}"
                            placeholder="Masukkan nama admin"
                            required
                        >

                    </div>

                </div>

                <hr class="profil-divider">

                {{-- KEAMANAN AKUN --}}
                <div class="profil-section">

                    <h4 class="profil-section-title">
                        ✦ Keamanan Akun
                    </h4>

                    <p class="profil-description">
                        Perbarui password untuk menjaga keamanan
                        akun administrator.
                    </p>

                    <div class="profil-security-info">
                        <strong>Informasi keamanan</strong><br>
                        Kosongkan kolom password jika kamu tidak
                        ingin mengganti password saat ini.
                    </div>

                    {{-- PASSWORD BARU --}}
                    <div class="profil-form-group">

                        <label class="profil-label">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="profil-input"
                            placeholder="Masukkan password baru"
                            autocomplete="new-password"
                        >

                        <small class="profil-help">
                            Password minimal 8 karakter.
                        </small>

                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="profil-form-group">

                        <label class="profil-label">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="profil-input"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password"
                        >

                    </div>

                </div>

                {{-- TOMBOL SIMPAN --}}
                <button type="submit" class="profil-button">
                    ✓ Simpan Perubahan
                </button>

            </form>

        </div>

    </div>

</div>

@endsection
