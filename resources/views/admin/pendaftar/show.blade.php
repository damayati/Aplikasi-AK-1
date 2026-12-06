
@extends('layouts.admin')

@section('title', 'Detail Pendaftar - AK/I')

@section('content')

<style>
/* =====================================================
   DETAIL PENDAFTAR AK/I
   FINAL DESIGN - EMERALD GREEN PREMIUM 3D
   Tampilan saja, proses Blade tetap dipertahankan
===================================================== */

.detail-page {
    --green: #00d98b;
    --green-light: #8affc5;
    --green-dark: #064936;
    --text: #ffffff;

    position: relative;
    isolation: isolate;
    width: 100%;
    min-height: 100vh;
    padding: 22px;
    overflow: hidden;
    border-radius: 18px;
    color: var(--text);
    font-family: 'Segoe UI', Arial, sans-serif;

    background:
        radial-gradient(ellipse at 8% 5%, rgba(0,255,160,.19), transparent 32%),
        radial-gradient(ellipse at 95% 15%, rgba(0,190,120,.15), transparent 32%),
        radial-gradient(ellipse at 80% 90%, rgba(0,255,140,.10), transparent 30%),
        linear-gradient(135deg, #031e18, #073b2c 52%, #021b16);
}

.detail-page *,
.detail-page *::before,
.detail-page *::after {
    box-sizing: border-box;
}

.detail-page .detail-content {
    position: relative;
    z-index: 1;
}

/* DEKORASI LATAR */

.detail-page::before,
.detail-page::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
    animation: detailFloat 13s ease-in-out infinite alternate;
}

.detail-page::before {
    width: 320px;
    height: 320px;
    top: 70px;
    right: -150px;
    border: 35px solid rgba(0,255,160,.12);
    box-shadow: 0 0 60px rgba(0,255,160,.15);
}

.detail-page::after {
    width: 260px;
    height: 260px;
    bottom: 70px;
    left: -140px;
    border: 30px solid rgba(0,200,120,.12);
    box-shadow: 0 0 60px rgba(0,255,160,.13);
    animation-delay: -5s;
}

@keyframes detailFloat {
    from { transform: translate(0,0) rotate(0deg); }
    to { transform: translate(25px,-20px) rotate(15deg); }
}

/* HEADER UTAMA */

.detail-page .detail-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 29px;
    margin-bottom: 22px;
    border-radius: 19px;

    border: 2px solid #65ffc0;
    border-top: 3px solid #a4ffda;
    border-bottom: 7px solid #00452f;

    background:
        radial-gradient(circle at 92% 5%, rgba(255,255,255,.18), transparent 30%),
        linear-gradient(112deg, #006b49, #009b65 52%, #07583e);

    box-shadow:
        0 14px 28px rgba(0,0,0,.38),
        0 5px 0 rgba(0,0,0,.18),
        inset 0 1px 0 rgba(255,255,255,.3),
        0 0 24px rgba(0,255,160,.22);
}

.detail-page .detail-hero::after,
.detail-page .card-header::after {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 120px;
    height: 100%;
    pointer-events: none;
    opacity: .3;

    background: repeating-linear-gradient(
        130deg,
        transparent 0 12px,
        rgba(255,255,255,.3) 13px 18px,
        transparent 19px 28px
    );
}

.detail-page .hero-label {
    display: inline-block;
    padding: 7px 14px;
    margin-bottom: 11px;
    border-radius: 30px;

    background: linear-gradient(
        135deg,
        rgba(0,255,160,.3),
        rgba(255,255,255,.13)
    );

    border: 1px solid #a5ffd7;
    color: #effff5;
    font-size: 14px;
    font-weight: 900;
    letter-spacing: .8px;
    box-shadow: 0 3px 10px rgba(0,0,0,.2);
}

.detail-page .detail-hero h1 {
    margin: 0 0 8px;
    color: #ffffff;
    font-size: 30px;
    font-weight: 900;
    text-shadow: 0 3px 10px rgba(0,0,0,.45);
}

.detail-page .detail-hero p {
    margin: 0;
    color: #e4fff1;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.6;
}

/* TOMBOL KEMBALI */

.detail-page .back {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 12px 18px;
    margin-bottom: 21px;
    border-radius: 11px;

    color: #ffffff;
    text-decoration: none;
    font-size: 15px;
    font-weight: 900;

    background: linear-gradient(135deg,#00a96b,#00d98b,#087b50);

    border: 2px solid #8bffca;
    border-bottom: 5px solid #005337;

    box-shadow: 0 7px 15px rgba(0,0,0,.3);
    transition: .25s ease;
}

.detail-page .back:hover {
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 0 20px rgba(0,255,160,.35);
}

/* KARTU SETIAP BAGIAN */

.detail-page .card {
    position: relative;
    overflow: hidden;
    margin-bottom: 23px;
    border-radius: 17px;

    background: linear-gradient(145deg,#074431,#032b21);

    border: 2px solid rgba(44,238,158,.75);
    border-top: 2px solid rgba(190,255,220,.55);
    border-bottom: 6px solid #002d20;

    box-shadow:
        0 13px 26px rgba(0,0,0,.36),
        0 4px 0 rgba(0,0,0,.16),
        inset 0 1px 0 rgba(255,255,255,.1);

    transition: transform .25s ease, box-shadow .25s ease;
}

.detail-page .card:hover {
    transform: translateY(-2px);
    box-shadow:
        0 17px 30px rgba(0,0,0,.4),
        0 0 18px rgba(0,255,160,.17);
}

.detail-page .card::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 170px;
    height: 170px;
    pointer-events: none;
    background: radial-gradient(circle,rgba(255,255,255,.08),transparent 70%);
}

.detail-page .card-header {
    position: relative;
    overflow: hidden;
    padding: 18px 21px;

    border-bottom: 2px solid #97ffcf;
    border-left: 7px solid #8dffd0;

    background: linear-gradient(110deg,#007c50,#00a96a 58%,#087b51);
}

.detail-page .card-header h2 {
    position: relative;
    z-index: 1;
    margin: 0;

    color: #ffffff;
    font-size: 20px;
    font-weight: 900;
    letter-spacing: .2px;

    text-shadow: 0 2px 6px rgba(0,0,0,.45);
}

.detail-page .card-body {
    position: relative;
    padding: 23px;
}

/* WARNA JUDUL SETIAP BAGIAN */

.detail-page .card:nth-of-type(2) .card-header {
    background: linear-gradient(105deg,#006c48,#009d67,#087b50);
    border-left-color: #79ffd0;
}

.detail-page .card:nth-of-type(3) .card-header {
    background: linear-gradient(105deg,#075c43,#00875b,#0b9a68);
    border-left-color: #9affcf;
}

.detail-page .card:nth-of-type(4) .card-header {
    background: linear-gradient(105deg,#07553d,#087d50,#12a66d);
    border-left-color: #b0ff75;
}

.detail-page .card:nth-of-type(5) .card-header {
    background: linear-gradient(105deg,#006747,#009b61,#0a8051);
    border-left-color: #75ffc0;
}

.detail-page .card:nth-of-type(6) .card-header {
    background: linear-gradient(105deg,#07563d,#008b59,#079b68);
    border-left-color: #8dffb8;
}

.detail-page .card:nth-of-type(7) .card-header {
    background: linear-gradient(105deg,#07503b,#087c50,#0b9360);
    border-left-color: #b2ffd9;
}

.detail-page .card:nth-of-type(8) .card-header {
    background: linear-gradient(105deg,#006746,#00a56a,#087b50);
    border-left-color: #8bffd0;
}

.detail-page .card:nth-of-type(9) .card-header {
    background: linear-gradient(105deg,#064d39,#00875a,#079d68);
    border-left-color: #a2ffcf;
}

.detail-page .card:nth-of-type(10) .card-header {
    background: linear-gradient(105deg,#075a40,#009b65,#087b50);
    border-left-color: #b4ffdc;
}

/* FOTO DAN IDENTITAS */

.detail-page .profile {
    display: grid;
    grid-template-columns: 155px minmax(0,1fr);
    gap: 25px;
    align-items: start;
}

.detail-page .photo {
    width: 140px;
    min-height: 180px;

    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;
    padding: 5px;

    text-align: center;
    color: #eafff4;
    font-size: 14px;
    font-weight: 800;

    border-radius: 13px;
    border: 3px solid #61ffc0;

    background: linear-gradient(145deg,#07563f,#032d23);

    box-shadow:
        0 8px 20px rgba(0,0,0,.36),
        0 0 18px rgba(0,255,160,.28);
}

.detail-page .photo img {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 170px;
    object-fit: cover;
    border-radius: 8px;
}

/* KOTAK INFORMASI */

.detail-page .info-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 12px 15px;
}

.detail-page .info {
    display: flex;
    flex-direction: column;
    justify-content: center;

    min-width: 0;
    min-height: 76px;
    padding: 14px 16px;

    border-radius: 11px;

    background: linear-gradient(135deg,#0d533c,#05392a);

    border: 2px solid rgba(47,220,148,.7);
    border-bottom: 4px solid #003c2a;

    box-shadow:
        0 5px 12px rgba(0,0,0,.23),
        inset 0 1px 0 rgba(255,255,255,.08);

    transition: .2s ease;
}

.detail-page .info:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg,#087a52,#07563d);
    border-color: #8bffca;
    box-shadow: 0 0 16px rgba(0,255,160,.22);
}

.detail-page .label {
    display: block;
    margin-bottom: 7px;

    color: #c6ffe3;
    font-size: 15px;
    font-weight: 800;
    line-height: 1.5;
}

.detail-page .value {
    display: block;

    color: #ffffff;
    font-size: 17px;
    font-weight: 900;
    line-height: 1.6;

    overflow-wrap: anywhere;
}

/* STATUS PENDAFTARAN */

.detail-page .status {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 9px;

    font-size: 14px;
    font-weight: 900;

    border: 1px solid rgba(255,255,255,.35);
    box-shadow: 0 3px 8px rgba(0,0,0,.25);
}

.detail-page .menunggu {
    color: #fff4c2;
    background: linear-gradient(135deg,#76530b,#a16c0c);
    border-color: #ffd76a;
}

.detail-page .perbaikan {
    color: #fff0c7;
    background: linear-gradient(135deg,#874b0b,#a65e10);
    border-color: #ffca68;
}

.detail-page .terbit {
    color: #eafff3;
    background: linear-gradient(135deg,#087447,#07965b);
    border-color: #71ffb6;
}

.detail-page .ditolak {
    color: #fff0f0;
    background: linear-gradient(135deg,#8c2525,#b52c38);
    border-color: #ff9999;
}

/* TABEL PENDIDIKAN, KEAHLIAN, RIWAYAT */

.detail-page .table-wrap {
    width: 100%;
    overflow-x: auto;

    border-radius: 13px;
    border: 2px solid #42eaa7;

    box-shadow:
        0 9px 18px rgba(0,0,0,.28),
        0 0 12px rgba(0,255,160,.15);
}

.detail-page table {
    width: 100%;
    min-width: 500px;

    border-collapse: separate;
    border-spacing: 0;

    background: #073b2c;
}

.detail-page th {
    padding: 16px 14px;
    text-align: left;
    white-space: nowrap;

    color: #ffffff;
    font-size: 16px;
    font-weight: 900;

    background: linear-gradient(135deg,#006c48,#009b64,#087c51);

    border-right: 1px solid rgba(190,255,220,.4);
    border-bottom: 3px solid #72ffc2;
}

.detail-page th:last-child,
.detail-page td:last-child {
    border-right: 0;
}

.detail-page td {
    padding: 15px 14px;

    color: #ffffff;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.55;

    border-right: 1px solid rgba(68,226,157,.55);
    border-bottom: 1px solid rgba(68,226,157,.55);

    transition: background .2s ease;
}

.detail-page tbody tr:nth-child(odd) td {
    background: #104b38;
}

.detail-page tbody tr:nth-child(even) td {
    background: #093d2e;
}

.detail-page tbody tr:hover td {
    background: #126b49;
    color: #ffffff;
}

.detail-page tbody tr:last-child td {
    border-bottom: 0;
}

/* DOKUMEN */

.detail-page .document {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;

    padding: 15px 17px;
    margin-bottom: 12px;

    border-radius: 12px;

    background: linear-gradient(135deg,#10543d,#073c2d);

    border: 2px solid #32d994;
    border-bottom: 4px solid #00432e;

    box-shadow: 0 6px 13px rgba(0,0,0,.22);
    transition: .2s ease;
}

.detail-page .document:hover {
    transform: translateY(-2px);
    border-color: #8bffca;
    box-shadow: 0 0 16px rgba(0,255,160,.2);
}

.detail-page .document:last-child {
    margin-bottom: 0;
}

.detail-page .document-name {
    color: #ffffff;
    font-size: 16px;
    font-weight: 900;
    line-height: 1.5;
}

.detail-page .document-file {
    margin-top: 5px;
    color: #d3ffea;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.detail-page .document-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    flex-shrink: 0;
}

/* TOMBOL AKSI */

.detail-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    padding: 11px 16px;

    border-radius: 9px;
    color: #ffffff !important;

    font-size: 15px;
    font-weight: 900;
    line-height: 1.4;
    text-decoration: none;

    border: 2px solid #beffdc;
    border-bottom: 4px solid #003c29;

    box-shadow: 0 5px 12px rgba(0,0,0,.25);
    transition: .2s ease;
    cursor: pointer;
}

.detail-page .btn:hover {
    transform: translateY(-2px);
    filter: brightness(1.12);
}

.detail-page .btn:active {
    transform: translateY(1px);
}

.detail-page .btn-back {
    background: linear-gradient(135deg,#006b49,#00b875,#08794f);
}

.detail-page .btn-blue,
.detail-page .btn-green {
    background: linear-gradient(135deg,#00975e,#00d989,#087b50);
}

.detail-page .btn-red {
    background: linear-gradient(135deg,#c52e45,#9b202f);
    border-color: #ffb2b2;
    border-bottom-color: #62151e;
}

.detail-page .btn-orange {
    background: linear-gradient(135deg,#bd7410,#e2a124);
    border-color: #ffe6a3;
    border-bottom-color: #704000;
}

/* FORM VERIFIKASI */

.detail-page .form-group {
    margin-bottom: 18px;
}

.detail-page .form-group label {
    display: block;
    margin-bottom: 8px;

    color: #d4ffe8;
    font-size: 16px;
    font-weight: 900;
}

.detail-page .form-control {
    display: block;
    width: 100%;
    min-height: 46px;

    padding: 11px 13px;

    color: #ffffff;
    background: #0b4936;

    border: 2px solid #36d99a;
    border-bottom: 4px solid #005237;
    border-radius: 9px;

    font-family: inherit;
    font-size: 16px;
    font-weight: 700;

    outline: none;
    transition: .2s ease;
}

.detail-page .form-control:focus {
    border-color: #a2ffd2;
    box-shadow: 0 0 0 3px rgba(0,255,160,.2);
}

.detail-page .form-control option {
    color: #ffffff;
    background: #073b2c;
}

.detail-page textarea.form-control {
    min-height: 115px;
    resize: vertical;
}

.detail-page .form-control::placeholder {
    color: #c5e8d7;
}

.detail-page .form-group small {
    color: #d1ffe7 !important;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.5;
}

/* PESAN / NOTICE */

.detail-page .notice {
    padding: 14px 16px;
    margin-bottom: 17px;

    border-radius: 11px;

    font-size: 15px;
    font-weight: 700;
    line-height: 1.6;

    border: 2px solid;
    box-shadow: 0 5px 13px rgba(0,0,0,.2);
}

.detail-page .notice-success {
    color: #eafff3;
    background: linear-gradient(135deg,#075f40,#087447);
    border-color: #58f5a9;
}

.detail-page .notice-error {
    color: #fff0f0;
    background: linear-gradient(135deg,#842626,#682020);
    border-color: #ff9292;
}

.detail-page .notice-info {
    color: #eafff3;
    background: linear-gradient(135deg,#075b40,#087b53);
    border-color: #63eeb0;
}

.detail-page .empty {
    padding: 16px;

    border: 2px dashed #49d99b;
    border-radius: 10px;

    color: #e0ffed;
    background: rgba(4,68,47,.65);

    font-size: 15px;
    font-weight: 700;
    text-align: center;
}

.detail-page .history-title {
    margin: 25px 0 13px;
    padding-left: 12px;

    border-left: 5px solid #65ffb5;

    color: #ffffff;
    font-size: 20px;
    font-weight: 900;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .detail-page .profile {
        grid-template-columns: 1fr;
    }

    .detail-page .info-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .detail-page {
        padding: 12px;
        border-radius: 12px;
    }

    .detail-page .detail-hero {
        padding: 20px;
    }

    .detail-page .detail-hero h1 {
        font-size: 24px;
    }

    .detail-page .detail-hero p {
        font-size: 14px;
    }

    .detail-page .card-body {
        padding: 14px;
    }

    .detail-page .card-header h2 {
        font-size: 18px;
    }

    .detail-page .profile {
        gap: 17px;
    }

    .detail-page .photo {
        width: 125px;
        min-height: 155px;
    }

    .detail-page .photo img {
        min-height: 145px;
    }

    .detail-page .label {
        font-size: 14px;
    }

    .detail-page .value {
        font-size: 16px;
    }

    .detail-page .document {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-page .document-actions {
        width: 100%;
    }

    .detail-page .document-actions .btn {
        flex: 1;
    }

    .detail-page th,
    .detail-page td {
        font-size: 14px;
        padding: 12px;
    }

    .detail-page .btn {
        font-size: 14px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .detail-page *,
    .detail-page *::before,
    .detail-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="detail-page">
<div class="detail-content">

    {{-- HEADER HALAMAN --}}
    <div class="detail-hero">
        <span class="hero-label">SISTEM INFORMASI AK/I</span>
        <h1>Detail Data Pendaftar</h1>
        <p>Informasi lengkap pencari kerja dan proses verifikasi pendaftaran AK/I.</p>
    </div>

    <a href="{{ route('admin.pendaftar.index') }}" class="back">
        ← Kembali ke Data Pendaftar
    </a>

    {{-- 1. DATA IDENTITAS --}}
    <div class="card">
        <div class="card-header">
            <h2>1. Data Identitas</h2>
        </div>

        <div class="card-body">
            <div class="profile">
                <div>
                    @php
                        $foto = $pencariKerja->dokumen->firstWhere('jenisdokumen', 'foto');
                    @endphp

                    <div class="photo">
                        @if($foto && $foto->path)
                            <img
                                src="{{ route('admin.pendaftar.dokumen', [
                                    'pencariKerja' => $pencariKerja->id,
                                    'dokumen' => $foto->id
                                ]) }}"
                                alt="Foto {{ $pencariKerja->namalengkap }}"
                                onerror="this.style.display='none'; this.parentElement.textContent='Foto gagal ditampilkan';"
                            >
                        @else
                            Foto belum tersedia
                        @endif
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info">
                        <span class="label">Nomor Pendaftaran</span>
                        <span class="value">{{ $pencariKerja->nomorpendaftaran }}</span>
                    </div>

                    <div class="info">
                        <span class="label">NIK</span>
                        <span class="value">{{ $pencariKerja->nik }}</span>
                    </div>

                    <div class="info">
                        <span class="label">Nama Lengkap</span>
                        <span class="value">{{ $pencariKerja->namalengkap }}</span>
                    </div>

                    <div class="info">
                        <span class="label">Tempat / Tanggal Lahir</span>
                        <span class="value">
                            {{ $pencariKerja->tempatlahir }}
                            /
                            {{ $pencariKerja->tanggallahir
                                ? $pencariKerja->tanggallahir->format('d-m-Y')
                                : '-' }}
                        </span>
                    </div>

                    <div class="info">
                        <span class="label">Jenis Kelamin</span>
                        <span class="value">{{ $pencariKerja->jeniskelamin }}</span>
                    </div>

                    <div class="info">
                        <span class="label">Status Perkawinan</span>
                        <span class="value">{{ $pencariKerja->statusperkawinan }}</span>
                    </div>

                    <div class="info">
                        <span class="label">Agama</span>
                        <span class="value">{{ $pencariKerja->agama }}</span>
                    </div>

                    <div class="info">
                        <span class="label">Status Pendaftaran</span>
                        <span class="value">
                            @if($pencariKerja->status === 'MENUNGGU VERIFIKASI')
                                <span class="status menunggu">Menunggu Verifikasi</span>
                            @elseif($pencariKerja->status === 'PERLU PERBAIKAN')
                                <span class="status perbaikan">Perlu Perbaikan</span>
                            @elseif($pencariKerja->status === 'AK/I TERBIT')
                                <span class="status terbit">AK/I Terbit</span>
                            @elseif($pencariKerja->status === 'DITOLAK')
                                <span class="status ditolak">Ditolak</span>
                            @elseif($pencariKerja->status === 'MENUNGGU PENERBITAN')
                                <span class="status menunggu">Menunggu Penerbitan</span>
                            @else
                                {{ $pencariKerja->status }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. DATA ALAMAT DAN KONTAK --}}
    <div class="card">
        <div class="card-header">
            <h2>2. Data Alamat & Kontak</h2>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info">
                    <span class="label">Provinsi</span>
                    <span class="value">{{ $pencariKerja->provinsi }}</span>
                </div>

                <div class="info">
                    <span class="label">Kabupaten</span>
                    <span class="value">{{ $pencariKerja->kabupaten }}</span>
                </div>

                <div class="info">
                    <span class="label">Kecamatan</span>
                    <span class="value">{{ $pencariKerja->kecamatan }}</span>
                </div>

                <div class="info">
                    <span class="label">Desa</span>
                    <span class="value">{{ $pencariKerja->desa }}</span>
                </div>

                <div class="info">
                    <span class="label">Alamat</span>
                    <span class="value">{{ $pencariKerja->alamat }}</span>
                </div>

                <div class="info">
                    <span class="label">Nomor HP</span>
                    <span class="value">{{ $pencariKerja->nohp ?: '-' }}</span>
                </div>

                <div class="info">
                    <span class="label">Email</span>
                    <span class="value">{{ $pencariKerja->email ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. RIWAYAT PENDIDIKAN --}}
    <div class="card">
        <div class="card-header">
            <h2>3. Riwayat Pendidikan</h2>
        </div>

        <div class="card-body">
            @if($pencariKerja->pendidikan->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Sekolah</th>
                                <th>Program Studi</th>
                                <th>Tahun Masuk</th>
                                <th>Tahun Lulus</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pencariKerja->pendidikan as $index => $pendidikan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pendidikan->namasekolah ?? '-' }}</td>
                                    <td>{{ $pendidikan->programstudi ?? '-' }}</td>
                                    <td>{{ $pendidikan->tahunmasuk ?? '-' }}</td>
                                    <td>{{ $pendidikan->tahunlulus ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">Belum ada data pendidikan.</div>
            @endif
        </div>
    </div>

    {{-- 4. KEAHLIAN --}}
    <div class="card">
        <div class="card-header">
            <h2>4. Keahlian</h2>
        </div>

        <div class="card-body">
            @if($pencariKerja->keahlian->count())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Keahlian</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pencariKerja->keahlian as $index => $keahlian)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $keahlian->namakeahlian ?? '-' }}</td>
                                    <td>{{ $keahlian->keterangan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">Belum ada data keahlian.</div>
            @endif
        </div>
    </div>

    {{-- 5. INFORMASI PEKERJAAN --}}
    <div class="card">
        <div class="card-header">
            <h2>5. Informasi Pekerjaan</h2>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info">
                    <span class="label">Status Pekerjaan</span>
                    <span class="value">{{ $pencariKerja->statuspekerjaan ?: '-' }}</span>
                </div>

                <div class="info">
                    <span class="label">Diterima di / Penempatan</span>
                    <span class="value">{{ $pencariKerja->diterimadipenempatan ?: '-' }}</span>
                </div>

                <div class="info">
                    <span class="label">Tanggal Mulai / Penempatan</span>
                    <span class="value">
                        {{ $pencariKerja->tanggalpenempatan
                            ? $pencariKerja->tanggalpenempatan->format('d-m-Y')
                            : '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- 6. DOKUMEN PERSYARATAN --}}
    <div class="card">
        <div class="card-header">
            <h2>6. Dokumen Persyaratan</h2>
        </div>

        <div class="card-body">
            @if($pencariKerja->dokumen->count())
                @foreach($pencariKerja->dokumen as $dokumen)
                    <div class="document">
                        <div>
                            <div class="document-name">
                                {{ strtoupper($dokumen->jenisdokumen) }}
                            </div>

                            <div class="document-file">
                                {{ $dokumen->namafile }}
                            </div>
                        </div>

                        <div class="document-actions">
                            <a
                                href="{{ route('admin.pendaftar.dokumen', [
                                    'pencariKerja' => $pencariKerja->id,
                                    'dokumen' => $dokumen->id
                                ]) }}"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-blue"
                            >
                                Lihat
                            </a>

                            <a
                                href="{{ route('admin.pendaftar.dokumen.download', [
                                    'pencariKerja' => $pencariKerja->id,
                                    'dokumen' => $dokumen->id
                                ]) }}"
                                class="btn btn-green"
                            >
                                Download
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty">Belum ada dokumen.</div>
            @endif
        </div>
    </div>

    {{-- 7. INFORMASI PENDAFTARAN --}}
    <div class="card">
        <div class="card-header">
            <h2>7. Informasi Pendaftaran</h2>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info">
                    <span class="label">Nomor Pendaftaran</span>
                    <span class="value">{{ $pencariKerja->nomorpendaftaran }}</span>
                </div>

                <div class="info">
                    <span class="label">Kode Akses</span>
                    <span class="value">{{ $pencariKerja->kodeakses }}</span>
                </div>

                <div class="info">
                    <span class="label">Tanggal & Waktu Pendaftaran</span>
                    <span class="value">
                        {{ $pencariKerja->created_at
                            ? $pencariKerja->created_at->format('d-m-Y H:i:s')
                            : '-' }}
                    </span>
                </div>

                <div class="info">
                    <span class="label">Catatan</span>
                    <span class="value">{{ $pencariKerja->catatan ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 8. PROSES VERIFIKASI --}}
    <div class="card">
        <div class="card-header">
            <h2>8. Verifikasi Pendaftar</h2>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="notice notice-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="notice notice-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="notice notice-error">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- MENUNGGU VERIFIKASI / PERLU PERBAIKAN --}}
            @if(in_array(
                $pencariKerja->status,
                ['MENUNGGU VERIFIKASI', 'PERLU PERBAIKAN'],
                true
            ))

                <div class="notice notice-info">
                    Periksa identitas dan dokumen pendaftar terlebih dahulu,
                    lalu pilih keputusan verifikasi.
                </div>

                <form
                    action="{{ route('admin.pendaftar.verifikasi', $pencariKerja->id) }}"
                    method="POST"
                >
                    @csrf

                    <div class="form-group">
                        <label for="aksi">Keputusan Verifikasi</label>

                        <select name="aksi" id="aksi" class="form-control" required>
                            <option value="">-- Pilih Keputusan --</option>

                            <option value="DISETUJUI"
                                {{ old('aksi') === 'DISETUJUI' ? 'selected' : '' }}>
                                Setujui Pendaftar
                            </option>

                            <option value="PERLU PERBAIKAN"
                                {{ old('aksi') === 'PERLU PERBAIKAN' ? 'selected' : '' }}>
                                Minta Perbaikan
                            </option>

                            <option value="DITOLAK"
                                {{ old('aksi') === 'DITOLAK' ? 'selected' : '' }}>
                                Tolak Pendaftaran
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan Admin</label>

                        <textarea
                            name="catatan"
                            id="catatan"
                            class="form-control"
                            maxlength="5000"
                            placeholder="Isi alasan perbaikan atau penolakan. Wajib untuk keputusan Perlu Perbaikan atau Tolak."
                        >{{ old('catatan', $pencariKerja->catatan) }}</textarea>

                        <small style="display:block; margin-top:7px;">
                            Catatan wajib diisi jika memilih Perlu Perbaikan atau Tolak.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-blue">
                        Simpan Keputusan Verifikasi
                    </button>
                </form>

            {{-- MENUNGGU PENERBITAN --}}
            @elseif($pencariKerja->status === 'MENUNGGU PENERBITAN')

                <div class="notice notice-info">
                    Pendaftar telah disetujui dan siap diterbitkan kartu AK/I.
                </div>

                <form
                    action="{{ route('admin.pendaftar.terbitkan', $pencariKerja->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menerbitkan kartu AK/I untuk pendaftar ini?');"
                >
                    @csrf

                    <button type="submit" class="btn btn-green">
                        Terbitkan AK/I
                    </button>
                </form>

            {{-- AK/I TERBIT --}}
            @elseif($pencariKerja->status === 'AK/I TERBIT')

                <div class="notice notice-success">
                    AK/I untuk pendaftar ini sudah berhasil diterbitkan.
                </div>

            {{-- DITOLAK --}}
            @elseif($pencariKerja->status === 'DITOLAK')

                <div class="notice notice-error">
                    Pendaftaran ini sudah ditolak.
                    Verifikasi tidak dapat diproses ulang.
                </div>

            @endif

            {{-- RIWAYAT VERIFIKASI --}}
            @if($pencariKerja->verifikasi && $pencariKerja->verifikasi->count())

                <h3 class="history-title">Riwayat Verifikasi</h3>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keputusan</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pencariKerja->verifikasi as $riwayat)
                                <tr>
                                    <td>
                                        {{ $riwayat->tanggalverifikasi
                                            ? \Illuminate\Support\Carbon::parse($riwayat->tanggalverifikasi)->format('d-m-Y H:i')
                                            : '-' }}
                                    </td>

                                    <td>{{ $riwayat->aksi }}</td>

                                    <td>{{ $riwayat->catatan ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

    <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-back">
        ← Kembali
    </a>

</div>
</div>

@endsection
