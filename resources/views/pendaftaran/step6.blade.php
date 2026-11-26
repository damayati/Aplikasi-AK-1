<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Step 6 - Foto & Dokumen | Sistem Informasi AK/I</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Roboto, Arial, Helvetica, sans-serif;
            background-color: #041f1a;
            background-image:
                radial-gradient(circle at 12% 20%, rgba(16, 185, 129, 0.32), transparent 42%),
                radial-gradient(circle at 88% 75%, rgba(245, 158, 11, 0.25), transparent 45%),
                radial-gradient(circle at 85% 15%, rgba(236, 72, 153, 0.18), transparent 38%),
                radial-gradient(rgba(255, 255, 255, 0.08) 1.5px, transparent 1.5px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 26px 26px;
            color: #ffffff;
            line-height: 1.6;
        }

        /* =========================
           TOPBAR 3D EMERALD & GOLD
        ========================= */

        .topbar {
            background: linear-gradient(135deg, #064e3b 0%, #0f766e 100%);
            color: white;
            padding: 22px 24px;
            border-bottom: 5px solid #fbbf24;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        }

        .topbar-container {
            max-width: 1050px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #064e3b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 14px;
            border-bottom: 4px solid #92400e;
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.45);
            flex-shrink: 0;
        }

        .topbar h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 900;
            color: #ffffff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }

        .topbar p {
            margin: 3px 0 0;
            font-size: 13px;
            color: #a7f3d0;
        }

        .topbar-step-badge {
            background: rgba(253, 224, 71, 0.18);
            border: 1px solid rgba(253, 224, 71, 0.6);
            color: #fef08a;
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
            box-shadow: 0 0 16px rgba(251, 191, 36, 0.25);
        }

        .container {
            max-width: 1050px;
            margin: 36px auto 55px;
            padding: 0 20px;
        }

        /* =========================
           CARD 3D GLOWING
        ========================= */

        .card {
            background: linear-gradient(155deg, #0b463a 0%, #05261f 100%);
            border: 1px solid rgba(52, 211, 153, 0.38);
            border-top: 6px solid #34d399;
            border-bottom: 10px solid #021410;
            border-radius: 28px;
            box-shadow:
                0 28px 60px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(16, 185, 129, 0.25);
            overflow: hidden;
            position: relative;
        }

        .card::before {
            content: "";
            position: absolute;
            top: -30%;
            left: -15%;
            width: 130%;
            height: 55%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.09) 0%, rgba(255, 255, 255, 0) 100%);
            transform: rotate(-5deg);
            pointer-events: none;
        }

        /* =========================
           PROGRESS 7 STEP (3D TIMBUL)
        ========================= */

        .progress-wrapper {
            padding: 28px 32px 10px;
            position: relative;
            z-index: 2;
        }

        .progress {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: rgba(6, 44, 36, 0.72);
            backdrop-filter: blur(12px);
            padding: 18px 20px;
            border-radius: 20px;
            border: 1px solid rgba(52, 211, 153, 0.28);
            border-bottom: 5px solid #021410;
            box-shadow: 0 16px 35px rgba(0, 0, 0, 0.4);
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 70px;
            position: relative;
            flex: 1;
        }

        .circle {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-bottom: 4px solid rgba(0, 0, 0, 0.4);
            color: #a7f3d0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            z-index: 2;
            transition: all 0.25s ease;
        }

        .progress-step.completed .circle {
            background: linear-gradient(135deg, #34d399, #059669);
            color: #022c22;
            border: none;
            border-bottom: 4px solid #064e3b;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.5);
        }

        .progress-step.active .circle {
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #1f2937;
            border: none;
            border-bottom: 4px solid #92400e;
            transform: translateY(-3px) scale(1.06);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.65);
        }

        .label {
            margin-top: 8px;
            font-size: 11.5px;
            color: #a7f3d0;
            text-align: center;
            font-weight: 600;
        }

        .progress-step.completed .label {
            color: #6ee7b7;
            font-weight: 800;
        }

        .progress-step.active .label {
            color: #fde047;
            font-weight: 800;
        }

        .line {
            height: 3px;
            background: rgba(52, 211, 153, 0.25);
            flex: 1;
            margin: 0 -5px;
            margin-top: -24px;
        }

        .line.completed {
            background: #34d399;
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.5);
        }

        .content {
            padding: 36px;
            position: relative;
            z-index: 2;
        }

        .title h2 {
            margin: 0;
            font-size: 26px;
            color: #fde047;
            font-weight: 900;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .title p {
            margin: 7px 0 0;
            color: #d1fae5;
            font-size: 14px;
        }

        /* =========================
           ALERTS
        ========================= */

        .alert {
            padding: 14px 16px;
            border-radius: 14px;
            margin: 22px 0;
            font-size: 14px;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.25), rgba(5, 150, 105, 0.4));
            border: 1px solid #34d399;
            border-left: 5px solid #10b981;
            color: #d1fae5;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.25), rgba(159, 18, 57, 0.42));
            border: 1px solid #fb7185;
            border-left: 5px solid #f43f5e;
            color: #ffe4e6;
            box-shadow: 0 8px 20px rgba(244, 63, 94, 0.25);
        }

        /* =========================
           REQUIREMENTS BOX
        ========================= */

        .requirements {
            background: rgba(2, 23, 19, 0.75);
            border: 1px solid rgba(52, 211, 153, 0.35);
            border-left: 5px solid #34d399;
            border-radius: 16px;
            padding: 20px 22px;
            margin: 24px 0;
        }

        .requirements h3 {
            margin: 0 0 10px;
            font-size: 15px;
            color: #fef08a;
            font-weight: 800;
        }

        .requirements ul {
            margin: 0;
            padding-left: 20px;
        }

        .requirements li {
            margin: 6px 0;
            font-size: 13.5px;
            color: #d1fae5;
        }

        .section {
            margin-top: 30px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 900;
            color: #fde047;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px dashed rgba(52, 211, 153, 0.3);
        }

        .upload-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .upload-box {
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 16px;
            padding: 22px;
            background: rgba(2, 23, 19, 0.75);
            transition: all 0.25s ease;
        }

        .upload-box:hover {
            border-color: #34d399;
            background: rgba(5, 38, 31, 0.85);
        }

        .upload-box.required {
            border-left: 5px solid #34d399;
        }

        .upload-box.optional {
            border-left: 5px solid #94a3b8;
        }

        .upload-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .upload-title strong {
            font-size: 15px;
            color: #ffffff;
            font-weight: 800;
        }

        .badge {
            font-size: 11px;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .badge-required {
            background: rgba(253, 224, 71, 0.18);
            border: 1px solid rgba(253, 224, 71, 0.45);
            color: #fef08a;
        }

        .badge-optional {
            background: rgba(255, 255, 255, 0.12);
            color: #cbd5e1;
        }

        .description {
            font-size: 12.5px;
            color: #a7f3d0;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        input[type="file"] {
            width: 100%;
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-radius: 12px;
            padding: 11px 14px;
            background: rgba(2, 23, 19, 0.95);
            color: #ffffff;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #1f2937;
            padding: 7px 14px;
            border: none;
            border-radius: 8px;
            font-weight: 800;
            cursor: pointer;
            margin-right: 12px;
            transition: all 0.2s ease;
        }

        input[type="file"]::file-selector-button:hover {
            transform: translateY(-1px);
        }

        input[type="file"]:focus {
            outline: none;
            border-color: #fde047;
            box-shadow: 0 0 16px rgba(251, 191, 36, 0.25);
        }

        .error-text {
            color: #fda4af;
            font-size: 12px;
            font-weight: 600;
            margin-top: 7px;
        }

        .photo-note {
            margin-top: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(245, 158, 11, 0.15);
            border: 1px solid rgba(245, 158, 11, 0.4);
            color: #fef08a;
            font-size: 12px;
            line-height: 1.5;
        }

        /* =========================
           BUTTONS 3D
        ========================= */

        .buttons {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 35px;
            padding-top: 26px;
            border-top: 2px dashed rgba(52, 211, 153, 0.3);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 26px;
            border-radius: 15px;
            border: none;
            font-size: 14px;
            font-weight: 900;
            letter-spacing: 0.4px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.12);
            color: #ecfdf5;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: 5px solid rgba(0, 0, 0, 0.45);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .btn-next {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #1f2937;
            border-top: 2px solid #fef9c3;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.5);
        }

        .btn-next:hover {
            box-shadow: 0 16px 34px rgba(251, 191, 36, 0.75);
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 800px) {
            .topbar-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .upload-grid {
                grid-template-columns: 1fr;
            }

            .progress-wrapper {
                overflow-x: auto;
            }

            .progress {
                min-width: 650px;
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 0 10px;
            }

            .content {
                padding: 22px 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .title h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-container">
            <div class="topbar-brand">
                <div class="topbar-logo">AK/I</div>
                <div>
                    <h1>Sistem Informasi Pendaftaran AK/I</h1>
                    <p>Kartu Tanda Bukti Pendaftaran Pencari Kerja Kabupaten Aceh Tamiang</p>
                </div>
            </div>
            <div class="topbar-step-badge">✨ Langkah 6 dari 7</div>
        </div>
    </div>

    <div class="container">

        <div class="card">

            {{-- PROGRESS --}}
            <div class="progress-wrapper">

                <div class="progress">

                    <div class="progress-step completed">
                        <div class="circle">✓</div>
                        <div class="label">Identitas</div>
                    </div>

                    <div class="line completed"></div>

                    <div class="progress-step completed">
                        <div class="circle">✓</div>
                        <div class="label">Alamat</div>
                    </div>

                    <div class="line completed"></div>

                    <div class="progress-step completed">
                        <div class="circle">✓</div>
                        <div class="label">Pendidikan</div>
                    </div>

                    <div class="line completed"></div>

                    <div class="progress-step completed">
                        <div class="circle">✓</div>
                        <div class="label">Keahlian</div>
                    </div>

                    <div class="line completed"></div>

                    <div class="progress-step completed">
                        <div class="circle">✓</div>
                        <div class="label">Pekerjaan</div>
                    </div>

                    <div class="line completed"></div>

                    <div class="progress-step active">
                        <div class="circle">6</div>
                        <div class="label">Foto & Dokumen</div>
                    </div>

                    <div class="line"></div>

                    <div class="progress-step">
                        <div class="circle">7</div>
                        <div class="label">Konfirmasi</div>
                    </div>

                </div>

            </div>


            <div class="content">

                <div class="title">
                    <h2>Foto & Dokumen</h2>
                    <p>
                        Silakan unggah pas foto dan dokumen persyaratan
                        untuk melanjutkan proses pendaftaran AK/I.
                    </p>
                </div>


                {{-- SUCCESS --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


                {{-- ERROR --}}
                @if($errors->any())
                    <div class="alert alert-error">
                        <strong>Terdapat kesalahan:</strong>
                        <ul style="margin:8px 0 0;padding-left:20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- KETENTUAN --}}
                <div class="requirements">

                    <h3>Ketentuan Upload Dokumen</h3>

                    <ul>
                        <li>
                            Pas foto wajib berupa foto terbaru, berwarna,
                            dan menggunakan latar belakang polos/layak
                            seperti biru, merah, atau warna resmi lainnya.
                        </li>

                        <li>
                            Pas foto menerima format
                            <strong>JPG, JPEG, atau PNG</strong>.
                        </li>

                        <li>
                            Ukuran pas foto maksimal
                            <strong>2 MB</strong>.
                        </li>

                        <li>
                            KTP dan ijazah wajib diunggah dalam format
                            <strong>JPG, JPEG, PNG, atau PDF</strong>.
                        </li>

                        <li>
                            Dokumen lainnya bersifat opsional.
                        </li>

                        <li>
                            Pastikan seluruh dokumen terlihat jelas dan
                            dapat dibaca.
                        </li>
                    </ul>

                </div>


                <form
                    action="{{ route('pendaftaran.step6.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf


                    {{-- FOTO --}}
                    <div class="section">

                        <div class="section-title">
                            1. Pas Foto
                        </div>

                        <div class="upload-grid">

                            <div class="upload-box required">

                                <div class="upload-title">
                                    <strong>Pas Foto 3×4</strong>

                                    <span class="badge badge-required">
                                        WAJIB
                                    </span>
                                </div>

                                <div class="description">
                                    Upload pas foto terbaru dan berwarna.
                                    Foto akan digunakan pada cetakan resmi AK/I.
                                    Sistem akan menyiapkan foto untuk ukuran
                                    3×4 pada formulir.
                                </div>

                                <input
                                    type="file"
                                    name="foto"
                                    accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                    required
                                >

                                @error('foto')
                                    <div class="error-text">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="photo-note">
                                    <strong>Perhatian:</strong>
                                    Gunakan foto formal dengan wajah terlihat
                                    jelas. Hindari foto selfie, foto buram,
                                    dan latar belakang yang tidak sesuai.
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- DOKUMEN --}}
                    <div class="section">

                        <div class="section-title">
                            2. Dokumen Persyaratan
                        </div>

                        <div class="upload-grid">

                            {{-- KTP --}}
                            <div class="upload-box required">

                                <div class="upload-title">
                                    <strong>Kartu Tanda Penduduk (KTP)</strong>

                                    <span class="badge badge-required">
                                        WAJIB
                                    </span>
                                </div>

                                <div class="description">
                                    Upload foto/scan KTP yang jelas dan
                                    seluruh informasi dapat dibaca.
                                </div>

                                <input
                                    type="file"
                                    name="ktp"
                                    accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                    required
                                >

                                @error('ktp')
                                    <div class="error-text">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- IJAZAH --}}
                            <div class="upload-box required">

                                <div class="upload-title">
                                    <strong>Ijazah</strong>

                                    <span class="badge badge-required">
                                        WAJIB
                                    </span>
                                </div>

                                <div class="description">
                                    Upload foto/scan ijazah terakhir yang
                                    jelas dan dapat dibaca.
                                </div>

                                <input
                                    type="file"
                                    name="ijazah"
                                    accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                    required
                                >

                                @error('ijazah')
                                    <div class="error-text">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- DOKUMEN LAINNYA --}}
                            <div class="upload-box optional">

                                <div class="upload-title">
                                    <strong>Dokumen Lainnya</strong>

                                    <span class="badge badge-optional">
                                        OPSIONAL
                                    </span>
                                </div>

                                <div class="description">
                                    Jika memiliki dokumen pendukung lainnya
                                    yang diperlukan, silakan unggah di sini.
                                </div>

                                <input
                                    type="file"
                                    name="dokumenlainnya"
                                    accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                >

                                @error('dokumenlainnya')
                                    <div class="error-text">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- BUTTON --}}
                    <div class="buttons">

                        <a
                            href="{{ route('pendaftaran.step5') }}"
                            class="btn btn-back"
                        >
                            ← KEMBALI
                        </a>

                        <button
                            type="submit"
                            class="btn btn-next"
                        >
                            LANJUT KE KONFIRMASI →
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>