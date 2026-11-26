
@extends('layouts.admin')

@section('content')

<style>
    .profil-page {
        max-width: 1000px;
        margin: 0 auto;
        padding: 22px 22px 35px;
        background: linear-gradient(120deg, #e2f0e7, #f0f5eb);
        border-radius: 18px;
        color: #075b50;
    }

    .profil-page * {
        box-sizing: border-box;
    }

    /* JUDUL */
    .profil-heading {
        text-align: center;
        margin-bottom: 40px;
        padding-top: 18px;
    }

    .profil-heading h3 {
        font-size: 29px;
        font-weight: 800;
        color: #006653;
        margin: 0 0 7px;
    }

    .profil-heading p {
        color: #648477;
        font-size: 13px;
        margin: 0;
    }

    /* KARTU IDENTITAS */
    .profil-hero {
        position: relative;
        min-height: 330px;
        background: linear-gradient(120deg, #064d43, #08765c);
        border-radius: 17px 17px 0 0;
        border-top: 3px solid #d8b83f;
        border-bottom: 2px solid #e7c653;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px 20px;
        overflow: hidden;
        text-align: center;
    }

    .profil-hero::before {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(235, 206, 94, .25);
        border-radius: 50%;
        top: -125px;
        left: -45px;
        box-shadow: 0 0 0 18px rgba(255,255,255,.025),
                    0 0 0 38px rgba(255,255,255,.025);
    }

    .profil-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(235, 206, 94, .25);
        border-radius: 50%;
        bottom: -145px;
        right: -55px;
        box-shadow: 0 0 0 18px rgba(255,255,255,.025),
                    0 0 0 38px rgba(255,255,255,.025);
    }

    .profil-avatar {
        position: relative;
        z-index: 1;
        width: 140px;
        height: 140px;
        flex-shrink: 0;
        border-radius: 50%;
        overflow: hidden;
        background: #d9eee3;
        color: #08705b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 800;
        border: 5px solid #f2d77c;
        box-shadow: 0 0 0 6px rgba(255,255,255,.13),
                    0 5px 16px rgba(0,0,0,.20);
        margin-bottom: 22px;
    }

    .profil-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profil-hero h4 {
        position: relative;
        z-index: 1;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 10px;
    }

    .profil-role {
        position: relative;
        z-index: 1;
        display: inline-block;
        background: linear-gradient(135deg, #f5d878, #dfb947);
        color: #075b50;
        padding: 8px 24px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid #ffe7a0;
    }

    .profil-hero small {
        position: relative;
        z-index: 1;
        display: block;
        margin-top: 13px;
        color: #e5f5ec;
        font-size: 11px;
    }

    /* KARTU FORM */
    .profil-card {
        background: #f8fbf8;
        border: 1px solid #d3e6d9;
        border-top: none;
        border-radius: 0 0 16px 16px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(0,70,50,.06);
    }

    .profil-section-title {
        font-size: 17px;
        font-weight: 800;
        color: #075b50;
        margin-bottom: 6px;
    }

    .profil-description {
        font-size: 13px;
        color: #81988c;
        margin-bottom: 24px;
    }

    /* ALERT */
    .profil-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .profil-success {
        background: #e3f4e9;
        color: #207044;
        border: 1px solid #c5e5d0;
    }

    .profil-danger {
        background: #fff0ed;
        color: #a52c2c;
        border: 1px solid #f2d0ca;
    }

    /* FORM */
    .profil-form-group {
        margin-bottom: 21px;
    }

    .profil-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #315d4d;
        margin-bottom: 8px;
    }

    .profil-input {
        width: 100%;
        height: 44px;
        border: 1px solid #d2e3d8;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 13px;
        color: #365e52;
        background: #fff;
        outline: none;
        transition: .2s ease;
    }

    .profil-input:focus {
        border-color: #159477;
        box-shadow: 0 0 0 3px rgba(21,148,119,.10);
    }

    .profil-file {
        width: 100%;
        padding: 10px;
        border: 1px solid #d2e3d8;
        border-radius: 8px;
        background: #fff;
        color: #527365;
        font-size: 13px;
    }

    .profil-file:focus {
        border-color: #159477;
        outline: none;
    }

    .profil-help {
        display: block;
        color: #91a398;
        font-size: 12px;
        margin-top: 7px;
    }

    /* PREVIEW FOTO */
    .profil-photo-preview {
        margin-top: 13px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        background: #edf6ef;
        border: 1px solid #d5e8da;
        border-radius: 9px;
        width: fit-content;
    }

    .profil-photo-preview img {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
    }

    .profil-photo-preview span {
        font-size: 12px;
        color: #648477;
    }

    /* TOMBOL */
    .profil-button {
        border: none;
        border-radius: 8px;
        background: linear-gradient(135deg, #f4d36d, #dfb63e);
        color: #174c3c;
        padding: 12px 23px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        border-bottom: 2px solid #c99e29;
        transition: .2s ease;
    }

    .profil-button:hover {
        background: #e4bd4d;
        transform: translateY(-1px);
    }

    /* INFORMASI KEAMANAN */
    .profil-info-box {
        margin-top: 25px;
        padding: 16px 18px;
        background: linear-gradient(110deg, #edf6ef, #f0f3e3);
        border: 1px solid #d4e6d8;
        border-radius: 9px;
        color: #58796b;
        font-size: 13px;
        line-height: 1.8;
    }

    .profil-info-box strong {
        color: #08705b;
    }

    /* RESPONSIVE */
    @media(max-width: 600px) {
        .profil-page {
            padding: 15px 12px 25px;
        }

        .profil-heading {
            margin-bottom: 25px;
        }

        .profil-heading h3 {
            font-size: 23px;
        }

        .profil-hero {
            min-height: 290px;
        }

        .profil-avatar {
            width: 115px;
            height: 115px;
        }

        .profil-hero h4 {
            font-size: 20px;
        }

        .profil-card {
            padding: 18px;
        }

        .profil-button {
            width: 100%;
        }
    }
</style>

<div class="profil-page">

    {{-- JUDUL --}}
    <div class="profil-heading">
        <h3>Profil Petugas</h3>
        <p>Kelola informasi profil dan keamanan akun petugas.</p>
    </div>

    {{-- NOTIFIKASI --}}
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

    {{-- IDENTITAS PETUGAS --}}
    <div class="profil-hero">

        <div class="profil-avatar">

            @if(!empty($petugas->foto))

                <img
                    src="{{ asset('storage/' . $petugas->foto) }}"
                    alt="Foto Profil {{ $petugas->name }}"
                >

            @else

                {{ strtoupper(substr($petugas->name ?? 'P', 0, 1)) }}

            @endif

        </div>

        <h4>{{ $petugas->name }}</h4>

        <span class="profil-role">
            Petugas
        </span>

        <small>Informasi akun petugas</small>

    </div>

    {{-- FORM PROFIL --}}
    <div class="profil-card">

        <div class="profil-section-title">
            Informasi Profil
        </div>

        <p class="profil-description">
            Perbarui foto dan nama yang ditampilkan pada akun petugas.
        </p>

        <form
            action="{{ route('petugas.profil.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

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
                    Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                </small>

                @if(!empty($petugas->foto))

                    <div class="profil-photo-preview">

                        <img
                            src="{{ asset('storage/' . $petugas->foto) }}"
                            alt="Foto Profil"
                        >

                        <span>
                            Foto profil saat ini
                        </span>

                    </div>

                @endif

            </div>

            {{-- NAMA --}}
            <div class="profil-form-group">

                <label class="profil-label">
                    Nama Petugas
                </label>

                <input
                    type="text"
                    name="name"
                    class="profil-input"
                    value="{{ old('name', $petugas->name) }}"
                    placeholder="Masukkan nama petugas"
                    required
                >

            </div>

            <button
                type="submit"
                class="profil-button"
            >
                Simpan Perubahan
            </button>

        </form>

        {{-- INFORMASI PASSWORD --}}
        <div class="profil-info-box">

            <strong>✦ Informasi Keamanan</strong><br>

            Password akun petugas dikelola oleh
            <strong>Admin</strong> melalui menu
            <strong>Kelola Pengguna</strong>.

            Petugas tidak dapat mengganti password sendiri melalui halaman ini.

        </div>

    </div>

</div>

@endsection
