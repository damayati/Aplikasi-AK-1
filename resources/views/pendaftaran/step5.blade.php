<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Step 5 - Pekerjaan | Sistem Informasi AK/I</title>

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
            max-width: 1150px;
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
            width: 92%;
            max-width: 1150px;
            margin: 36px auto 55px;
        }

        /* =========================
           CARD 3D GLOWING
        ========================= */

        .header,
        .card {
            background: linear-gradient(155deg, #0b463a 0%, #05261f 100%);
            border: 1px solid rgba(52, 211, 153, 0.38);
            border-top: 6px solid #34d399;
            border-bottom: 10px solid #021410;
            border-radius: 28px;
            padding: 38px 36px;
            margin-bottom: 25px;
            box-shadow:
                0 28px 60px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(16, 185, 129, 0.25);
            position: relative;
            overflow: hidden;
        }

        .header::before,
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

        .header h1,
        .card h2 {
            margin: 0 0 8px;
            color: #fde047;
            font-size: 26px;
            font-weight: 900;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
        }

        .header p,
        .card-description {
            margin: 0;
            color: #d1fae5;
            font-size: 14px;
            line-height: 1.6;
            position: relative;
            z-index: 2;
        }

        /* =========================
           PROGRESS 7 STEP (3D TIMBUL)
        ========================= */

        .progress {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            margin-top: 25px;
            background: rgba(6, 44, 36, 0.72);
            backdrop-filter: blur(12px);
            padding: 18px 14px;
            border-radius: 22px;
            border: 1px solid rgba(52, 211, 153, 0.28);
            border-bottom: 5px solid #021410;
            box-shadow: 0 16px 35px rgba(0, 0, 0, 0.4);
        }

        .progress-item {
            text-align: center;
        }

        .progress-circle {
            width: 42px;
            height: 42px;
            margin: auto;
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
            transition: all 0.25s ease;
        }

        .progress-item.done .progress-circle {
            background: linear-gradient(135deg, #34d399, #059669);
            color: #022c22;
            border: none;
            border-bottom: 4px solid #064e3b;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.5);
        }

        .progress-item.active .progress-circle {
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #1f2937;
            border: none;
            border-bottom: 4px solid #92400e;
            transform: translateY(-3px) scale(1.06);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.65);
        }

        .progress-label {
            margin-top: 8px;
            font-size: 11.5px;
            color: #a7f3d0;
            font-weight: 600;
        }

        .progress-item.done .progress-label {
            color: #6ee7b7;
            font-weight: 800;
        }

        .progress-item.active .progress-label {
            color: #fde047;
            font-weight: 800;
        }

        /* =========================
           ALERTS
        ========================= */

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.25), rgba(5, 150, 105, 0.4));
            border: 1px solid #34d399;
            border-left: 5px solid #10b981;
            color: #d1fae5;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
            position: relative;
            z-index: 2;
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.25), rgba(159, 18, 57, 0.42));
            border: 1px solid #fb7185;
            border-left: 5px solid #f43f5e;
            color: #ffe4e6;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 8px 20px rgba(244, 63, 94, 0.25);
            position: relative;
            z-index: 2;
        }

        .alert-error ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        /* =========================
           FORM INPUTS & RADIO
        ========================= */

        .form-group {
            margin-bottom: 24px;
            position: relative;
            z-index: 2;
        }

        label {
            display: block;
            font-size: 13.5px;
            font-weight: 800;
            margin-bottom: 9px;
            color: #fef08a;
            letter-spacing: 0.3px;
        }

        .required {
            color: #fb7185;
            font-weight: 900;
        }

        select,
        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 13px 15px;
            background: rgba(2, 23, 19, 0.75);
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 14px;
            font-size: 14px;
            color: #ffffff;
            outline: none;
            transition: all 0.25s ease;
        }

        input::placeholder {
            color: rgba(167, 243, 208, 0.45);
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        select option {
            background: #05261f;
            color: #ffffff;
        }

        select:focus,
        input[type="text"]:focus,
        input[type="date"]:focus {
            background: rgba(2, 23, 19, 0.95);
            border-color: #fde047;
            border-bottom-color: #f59e0b;
            box-shadow: 0 0 22px rgba(251, 191, 36, 0.32);
        }

        .help {
            margin-top: 6px;
            font-size: 12px;
            color: #6ee7b7;
        }

        .radio-wrapper {
            display: grid;
            gap: 12px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(2, 23, 19, 0.65);
            border: 1.5px solid rgba(52, 211, 153, 0.3);
            border-bottom: 4px solid rgba(16, 185, 129, 0.35);
            padding: 14px 16px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .radio-option:hover {
            background: rgba(5, 38, 31, 0.85);
            border-color: #34d399;
        }

        .radio-option input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #f59e0b;
        }

        .radio-option span {
            font-size: 14px;
            color: #d1fae5;
            font-weight: 600;
        }

        /* =========================
           BUTTONS 3D
        ========================= */

        .buttons {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 32px;
            padding-top: 26px;
            border-top: 2px dashed rgba(52, 211, 153, 0.3);
            position: relative;
            z-index: 2;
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
            background: linear-gradient(135deg, #34d399 0%, #059669 100%);
            color: #022c22;
            border-top: 2px solid #a7f3d0;
            border-bottom: 6px solid #064e3b;
            box-shadow: 0 12px 26px rgba(16, 185, 129, 0.5);
        }

        .btn-next:hover {
            box-shadow: 0 16px 34px rgba(52, 211, 153, 0.75);
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 800px) {
            .topbar-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .progress {
                grid-template-columns: repeat(2, 1fr);
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 500px) {
            .container {
                width: 95%;
                margin: 20px auto;
            }

            .header,
            .card {
                padding: 22px 20px;
            }

            .header h1 {
                font-size: 24px;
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
                    <h1>Pendaftaran Kartu AK/I</h1>
                    <p>Sistem Informasi Pendaftaran Pencari Kerja Kabupaten Aceh Tamiang</p>
                </div>
            </div>
            <div class="topbar-step-badge">✨ Langkah 5 dari 7</div>
        </div>
    </div>

<div class="container">

    {{-- HEADER --}}
    <div class="header">

        <h1>
            Pendaftaran AK/I
        </h1>

        <p>
            Lengkapi data pekerjaan Anda dengan benar.
        </p>

        {{-- PROGRESS --}}
        <div class="progress">

            <div class="progress-item done">
                <div class="progress-circle">✓</div>
                <div class="progress-label">Identitas</div>
            </div>

            <div class="progress-item done">
                <div class="progress-circle">✓</div>
                <div class="progress-label">Alamat</div>
            </div>

            <div class="progress-item done">
                <div class="progress-circle">✓</div>
                <div class="progress-label">Pendidikan</div>
            </div>

            <div class="progress-item done">
                <div class="progress-circle">✓</div>
                <div class="progress-label">Keahlian</div>
            </div>

            <div class="progress-item active">
                <div class="progress-circle">5</div>
                <div class="progress-label">Pekerjaan</div>
            </div>

            <div class="progress-item">
                <div class="progress-circle">6</div>
                <div class="progress-label">Dokumen</div>
            </div>

            <div class="progress-item">
                <div class="progress-circle">7</div>
                <div class="progress-label">Konfirmasi</div>
            </div>

        </div>

    </div>


    {{-- FORM PEKERJAAN --}}
    <div class="card">

        <h2>
            Data Pekerjaan
        </h2>

        <p class="card-description">
            Silakan isi informasi pekerjaan atau status pekerjaan Anda saat ini.
        </p>


        {{-- SUCCESS --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif


        {{-- ERROR --}}
        @if($errors->any())

            <div class="alert-error">

                <strong>
                    Terdapat kesalahan:
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <form
            action="{{ route('pendaftaran.step5.store') }}"
            method="POST"
            style="margin-top: 22px;"
        >

            @csrf


            {{-- STATUS PEKERJAAN --}}
            <div class="form-group">

                <label>
                    Status Pekerjaan <span class="required">*</span>
                </label>

                <div class="radio-wrapper">

                    <label class="radio-option">

                        <input
                            type="radio"
                            name="statuspekerjaan"
                            value="Belum bekerja / sedang mencari pekerjaan"
                            {{ old('statuspekerjaan', $data['statuspekerjaan'] ?? '') == 'Belum bekerja / sedang mencari pekerjaan' ? 'checked' : '' }}
                        >

                        <span>
                            Belum bekerja / sedang mencari pekerjaan
                        </span>

                    </label>


                    <label class="radio-option">

                        <input
                            type="radio"
                            name="statuspekerjaan"
                            value="Sudah bekerja"
                            {{ old('statuspekerjaan', $data['statuspekerjaan'] ?? '') == 'Sudah bekerja' ? 'checked' : '' }}
                        >

                        <span>
                            Sudah bekerja
                        </span>

                    </label>


                    <label class="radio-option">

                        <input
                            type="radio"
                            name="statuspekerjaan"
                            value="Sudah diterima di tempat kerja"
                            {{ old('statuspekerjaan', $data['statuspekerjaan'] ?? '') == 'Sudah diterima di tempat kerja' ? 'checked' : '' }}
                        >

                        <span>
                            Sudah diterima di tempat kerja
                        </span>

                    </label>

                </div>

                <div class="help">
                    Pilih status pekerjaan yang sesuai dengan kondisi Anda saat melakukan pendaftaran.
                </div>

            </div>


            {{-- DITERIMA DI --}}
            <div class="form-group">

                <label for="diterimadipenempatan">
                    Diterima di
                </label>

                <input
                    type="text"
                    id="diterimadipenempatan"
                    name="diterimadipenempatan"
                    value="{{ old('diterimadipenempatan', $data['diterimadipenempatan'] ?? '') }}"
                    placeholder="Contoh: PT. ABC Indonesia"
                >

                <div class="help">
                    Isi jika Anda sudah diterima atau memiliki tempat kerja.
                </div>

            </div>


            {{-- TANGGAL MULAI --}}
            <div class="form-group">

                <label for="tanggalpenempatan">
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    id="tanggalpenempatan"
                    name="tanggalpenempatan"
                    value="{{ old('tanggalpenempatan', $data['tanggalpenempatan'] ?? '') }}"
                >

                <div class="help">
                    Isi jika sudah memiliki tanggal mulai bekerja.
                </div>

            </div>


            {{-- BUTTON --}}
            <div class="buttons">

                <a
                    href="{{ route('pendaftaran.step4') }}"
                    class="btn btn-back"
                >
                    ← KEMBALI KE KEAHLIAN
                </a>

                <button
                    type="submit"
                    class="btn btn-next"
                >
                    SIMPAN & LANJUT KE DOKUMEN →
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>