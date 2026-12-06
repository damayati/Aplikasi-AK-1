
@extends('layouts.admin')

@section('title', 'Profil Admin - Sistem Informasi AK/I')
@section('page_heading', 'Profil Admin')

@push('styles')
<style>
    .profil-page {
        max-width: 1080px;
        margin: 0 auto;
        padding: 25px 20px 45px;
        background: linear-gradient(145deg, #edf6ef, #e8f1e9);
        border-radius: 20px;
    }

    .profil-heading {
        text-align: center;
        margin-bottom: 25px;
    }

    .profil-heading h2 {
        font-size: 30px;
        font-weight: 900;
        color: #075c4c;
        margin-bottom: 8px;
    }

    .profil-heading p {
        color: #718579;
        font-size: 13px;
    }

    .profil-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #d9e8dc;
        box-shadow: 0 12px 35px rgba(18,67,48,.12);
    }

    .profil-header {
        text-align: center;
        padding: 40px 20px;
        background: linear-gradient(135deg, #063e35, #08765a);
        border-bottom: 4px solid #d9b650;
    }

    .profil-avatar {
        width: 145px;
        height: 145px;
        margin: 0 auto 18px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f3d77e, #fff0bd);
        color: #075c4c;
        font-size: 55px;
        font-weight: 900;
        border: 5px solid #f6e6b5;
        box-shadow: 0 0 0 7px rgba(255,255,255,.13);
    }

    .profil-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profil-header h3 {
        color: white;
        font-size: 27px;
        font-weight: 900;
        margin: 0 0 12px;
    }

    .profil-role {
        display: inline-block;
        background: linear-gradient(135deg, #f3d77e, #d9b54f);
        color: #234b37;
        padding: 8px 24px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 800;
    }

    .profil-header-text {
        margin-top: 13px;
        color: #d0e9db;
        font-size: 12px;
    }

    .profil-body {
        padding: 30px;
        background: #f3f7f2;
    }

    .profil-section {
        background: white;
        padding: 25px;
        border: 1px solid #dce8de;
        border-radius: 15px;
        margin-bottom: 22px;
        box-shadow: 0 4px 14px rgba(23,70,49,.045);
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
        margin-bottom: 23px;
    }

    .profil-form-group {
        margin-bottom: 20px;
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
        min-height: 47px;
        border: 1px solid #d4e2d7;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 13px;
        color: #334b3e;
        background: #fbfdfb;
        outline: none;
    }

    .profil-input:focus {
        border-color: #0da879;
        box-shadow: 0 0 0 3px rgba(16,185,129,.11);
    }

    .profil-file {
        width: 100%;
        padding: 12px;
        border: 1px solid #d4e2d7;
        border-radius: 10px;
        background: #fbfdfb;
        font-size: 13px;
    }

    .profil-help {
        display: block;
        color: #899a91;
        font-size: 12px;
        margin-top: 8px;
    }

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
        width: 65px;
        height: 65px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid white;
    }

    .profil-photo-preview span {
        font-size: 12px;
        font-weight: 600;
        color: #658174;
    }

    .profil-security-info {
        background: #e7f4eb;
        border: 1px solid #d8e7d6;
        padding: 16px;
        border-radius: 11px;
        margin-bottom: 22px;
        color: #38765b;
        font-size: 12px;
        line-height: 1.8;
    }

    .profil-divider {
        border: 0;
        border-top: 1px solid #d8e6dc;
        margin: 28px 0;
    }

    .profil-button {
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #07835f, #12b782);
        color: white;
        padding: 14px 27px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .profil-button:hover {
        background: linear-gradient(135deg, #066b4e, #099b70);
        transform: translateY(-2px);
    }

    .profil-alert {
        padding: 14px 18px;
        border-radius: 11px;
        margin-bottom: 18px;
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

    @media(max-width:600px) {
        .profil-page {
            padding: 15px 8px 25px;
        }

        .profil-heading h2 {
            font-size: 24px;
        }

        .profil-header {
            padding: 30px 15px;
        }

        .profil-avatar {
            width: 120px;
            height: 120px;
        }

        .profil-body {
            padding: 15px;
        }

        .profil-section {
            padding: 18px;
        }

        .profil-button {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="profil-page">

    <div class="profil-heading">
        <h2>Profil Admin</h2>
        <p>Kelola informasi profil dan keamanan akun administrator.</p>
    </div>

    @if(session('success'))
        <div class="profil-alert profil-success">
            ✓ {{ session('success') }}
        </div>
    @endif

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

                @if(
                    $admin->foto &&
                    \Illuminate\Support\Facades\Storage::disk('public')->exists($admin->foto)
                )

                    <img
                        src="{{ asset('storage/' . ltrim($admin->foto, '/')) }}"
                        alt="Foto Profil Admin"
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

        <div class="profil-body">

            <form
                action="{{ route('admin.profil.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                {{-- INFORMASI PROFIL --}}
                <div class="profil-section">

                    <h4 class="profil-section-title">
                        ✦ Informasi Profil
                    </h4>

                    <p class="profil-description">
                        Perbarui foto dan nama yang ditampilkan pada akun administrator.
                    </p>

                    <div class="profil-form-group">

                        <label class="profil-label">
                            Foto Profil
                        </label>

                        <input
                            type="file"
                            name="foto"
                            class="profil-file"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <small class="profil-help">
                            Format JPG, JPEG, PNG, atau WEBP.
                            Ukuran maksimal 2 MB.
                        </small>

                        @if(
                            $admin->foto &&
                            \Illuminate\Support\Facades\Storage::disk('public')->exists($admin->foto)
                        )

                            <div class="profil-photo-preview">

                                <img
                                    src="{{ asset('storage/' . ltrim($admin->foto, '/')) }}"
                                    alt="Foto Profil Saat Ini"
                                >

                                <span>Foto profil saat ini</span>

                            </div>

                        @endif

                    </div>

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
                        Perbarui password untuk menjaga keamanan akun administrator.
                    </p>

                    <div class="profil-security-info">
                        <strong>Informasi keamanan</strong><br>
                        Kosongkan kolom password jika tidak ingin mengganti password saat ini.
                    </div>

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

                <button type="submit" class="profil-button">
                    ✓ Simpan Perubahan
                </button>

            </form>

        </div>

    </div>

</div>

@endsection
