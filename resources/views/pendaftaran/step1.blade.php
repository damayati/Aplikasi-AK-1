<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Step 1 - Data Identitas | Pendaftaran AK/I</title>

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
            max-width: 1000px;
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
            max-width: 1000px;
            margin: 36px auto 55px;
            padding: 0 20px;
        }

        /* =========================
           PROGRESS 7 STEP (3D TIMBUL)
        ========================= */

        .progress {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            margin-bottom: 30px;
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

        .progress-item.active .progress-label {
            color: #fde047;
            font-weight: 800;
        }

        /* =========================
           CARD FORM 3D GLOWING
        ========================= */

        .card {
            background: linear-gradient(155deg, #0b463a 0%, #05261f 100%);
            border: 1px solid rgba(52, 211, 153, 0.38);
            border-top: 6px solid #34d399;
            border-bottom: 10px solid #021410;
            border-radius: 28px;
            padding: 38px 36px;
            box-shadow:
                0 28px 60px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(16, 185, 129, 0.25);
            position: relative;
            overflow: hidden;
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

        .card-header {
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 2px dashed rgba(52, 211, 153, 0.3);
            position: relative;
            z-index: 2;
        }

        .card-header h2 {
            margin: 0 0 6px;
            color: #fde047;
            font-size: 26px;
            font-weight: 900;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .card-header p {
            margin: 0;
            color: #d1fae5;
            font-size: 14px;
        }

        /* =========================
           FORM INPUT TIMBUL
        ========================= */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            position: relative;
            z-index: 2;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13.5px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #fef08a;
            letter-spacing: 0.3px;
        }

        .required {
            color: #fb7185;
            font-weight: 900;
        }

        input,
        select {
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

        select option {
            background: #05261f;
            color: #ffffff;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        input:focus,
        select:focus {
            background: rgba(2, 23, 19, 0.95);
            border-color: #fde047;
            border-bottom-color: #f59e0b;
            box-shadow: 0 0 22px rgba(251, 191, 36, 0.32);
        }

        .help {
            margin-top: 6px;
            color: #6ee7b7;
            font-size: 12px;
        }

        .error {
            margin-top: 6px;
            color: #fda4af;
            font-size: 12px;
            font-weight: 600;
        }

        /* =========================
           ALERT ERROR
        ========================= */

        .alert {
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 22px;
            font-size: 13.5px;
            position: relative;
            z-index: 2;
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.25), rgba(159, 18, 57, 0.42));
            border: 1px solid #fb7185;
            border-left: 5px solid #f43f5e;
            color: #ffe4e6;
            box-shadow: 0 8px 20px rgba(244, 63, 94, 0.25);
        }

        /* =========================
           FOOTER FORM & TOMBOL 3D
        ========================= */

        .form-footer {
            margin-top: 32px;
            padding-top: 26px;
            border-top: 2px dashed rgba(52, 211, 153, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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

        .btn-back {
            background: rgba(255, 255, 255, 0.12);
            color: #ecfdf5;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: 5px solid rgba(0, 0, 0, 0.45);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-2px);
        }

        .btn-next {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #1f2937;
            border-top: 2px solid #fef9c3;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.5);
        }

        .btn-next:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 34px rgba(251, 191, 36, 0.75);
        }

        .btn-next:active {
            transform: translateY(2px);
            border-bottom-width: 2px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 700px) {
            .topbar-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .progress {
                grid-template-columns: repeat(4, 1fr);
                row-gap: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .card {
                padding: 26px 20px;
            }

            .form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->

    <div class="topbar">

        <div class="topbar-container">

            <div class="topbar-brand">
                <div class="topbar-logo">
                    AK/I
                </div>

                <div>
                    <h1>
                        Pendaftaran Kartu AK/I
                    </h1>

                    <p>
                        Sistem Informasi Pendaftaran Pencari Kerja
                        Kabupaten Aceh Tamiang
                    </p>
                </div>
            </div>

            <div class="topbar-step-badge">
                ✨ Langkah 1 dari 7
            </div>

        </div>

    </div>


    <div class="container">

        <!-- PROGRESS -->

        <div class="progress">

            <div class="progress-item active">

                <div class="progress-circle">
                    1
                </div>

                <div class="progress-label">
                    Identitas
                </div>

            </div>


            <div class="progress-item">

                <div class="progress-circle">
                    2
                </div>

                <div class="progress-label">
                    Alamat
                </div>

            </div>


            <div class="progress-item">

                <div class="progress-circle">
                    3
                </div>

                <div class="progress-label">
                    Pendidikan
                </div>

            </div>


            <div class="progress-item">

                <div class="progress-circle">
                    4
                </div>

                <div class="progress-label">
                    Keahlian
                </div>

            </div>


            <div class="progress-item">

                <div class="progress-circle">
                    5
                </div>

                <div class="progress-label">
                    Pekerjaan
                </div>

            </div>


            <div class="progress-item">

                <div class="progress-circle">
                    6
                </div>

                <div class="progress-label">
                    Dokumen
                </div>

            </div>


            <div class="progress-item">

                <div class="progress-circle">
                    7
                </div>

                <div class="progress-label">
                    Konfirmasi
                </div>

            </div>

        </div>


        <!-- CARD -->

        <div class="card">

            <div class="card-header">

                <h2>
                    Data Identitas Pencari Kerja
                </h2>

                <p>
                    Silakan isi data diri dengan benar sesuai
                    dengan dokumen yang dimiliki.
                </p>

            </div>


            <!-- ERROR -->

            @if ($errors->any())

                <div class="alert alert-error">

                    <strong>
                        Periksa kembali data yang diisi.
                    </strong>

                    <ul style="margin:8px 0 0 18px;">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- FORM -->

            <form
                action="{{ route('pendaftaran.step1.store') }}"
                method="POST"
            >

                @csrf


                <div class="form-grid">

                    <!-- NIK -->

                    <div class="form-group">

                        <label for="nik">
                            NIK <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            value="{{ old('nik', $data['nik'] ?? '') }}"
                            maxlength="16"
                            inputmode="numeric"
                            placeholder="Masukkan 16 digit NIK"
                            required
                        >

                        <div class="help">
                            NIK harus terdiri dari 16 angka.
                        </div>

                        @error('nik')

                            <div class="error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- NAMA -->

                    <div class="form-group">

                        <label for="namalengkap">
                            Nama Lengkap <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="namalengkap"
                            name="namalengkap"
                            value="{{ old('namalengkap', $data['namalengkap'] ?? '') }}"
                            maxlength="150"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                        @error('namalengkap')

                            <div class="error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- TEMPAT LAHIR -->

                    <div class="form-group">

                        <label for="tempatlahir">
                            Tempat Lahir <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="tempatlahir"
                            name="tempatlahir"
                            value="{{ old('tempatlahir', $data['tempatlahir'] ?? '') }}"
                            maxlength="100"
                            placeholder="Contoh: Kuala Simpang"
                            required
                        >

                        @error('tempatlahir')

                            <div class="error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- TANGGAL LAHIR -->

                    <div class="form-group">

                        <label for="tanggallahir">
                            Tanggal Lahir <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            id="tanggallahir"
                            name="tanggallahir"
                            value="{{ old('tanggallahir', $data['tanggallahir'] ?? '') }}"
                            required
                        >

                        @error('tanggallahir')

                            <div class="error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- JENIS KELAMIN -->

                    <div class="form-group">

                        <label for="jeniskelamin">
                            Jenis Kelamin <span class="required">*</span>
                        </label>

                        <select
                            id="jeniskelamin"
                            name="jeniskelamin"
                            required
                        >

                            <option value="">
                                -- Pilih Jenis Kelamin --
                            </option>

                            <option
                                value="Laki-laki"
                                @selected(old('jeniskelamin', $data['jeniskelamin'] ?? '') === 'Laki-laki')
                            >
                                Laki-laki
                            </option>

                            <option
                                value="Perempuan"
                                @selected(old('jeniskelamin', $data['jeniskelamin'] ?? '') === 'Perempuan')
                            >
                                Perempuan
                            </option>

                        </select>

                        @error('jeniskelamin')

                            <div class="error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- STATUS PERKAWINAN -->

                    <div class="form-group">

                        <label for="statusperkawinan">
                            Status Perkawinan <span class="required">*</span>
                        </label>

                        <select
                            id="statusperkawinan"
                            name="statusperkawinan"
                            required
                        >

                            <option value="">
                                -- Pilih Status Perkawinan --
                            </option>

                            <option
                                value="Belum Kawin"
                                @selected(old('statusperkawinan', $data['statusperkawinan'] ?? '') === 'Belum Kawin')
                            >
                                Belum Kawin
                            </option>

                            <option
                                value="Kawin"
                                @selected(old('statusperkawinan', $data['statusperkawinan'] ?? '') === 'Kawin')
                            >
                                Kawin
                            </option>

                            <option
                                value="Cerai Hidup"
                                @selected(old('statusperkawinan', $data['statusperkawinan'] ?? '') === 'Cerai Hidup')
                            >
                                Cerai Hidup
                            </option>

                            <option
                                value="Cerai Mati"
                                @selected(old('statusperkawinan', $data['statusperkawinan'] ?? '') === 'Cerai Mati')
                            >
                                Cerai Mati
                            </option>

                        </select>

                        @error('statusperkawinan')

                            <div class="error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- AGAMA -->

                    <div class="form-group full">

                        <label for="agama">
                            Agama <span class="required">*</span>
                        </label>

                        <select
                            id="agama"
                            name="agama"
                            required
                        >

                            <option value="">
                                -- Pilih Agama --
                            </option>

                            <option
                                value="Islam"
                                @selected(old('agama', $data['agama'] ?? '') === 'Islam')
                            >
                                Islam
                            </option>

                            <option
                                value="Kristen"
                                @selected(old('agama', $data['agama'] ?? '') === 'Kristen')
                            >
                                Kristen
                            </option>

                            <option
                                value="Katolik"
                                @selected(old('agama', $data['agama'] ?? '') === 'Katolik')
                            >
                                Katolik
                            </option>

                            <option
                                value="Hindu"
                                @selected(old('agama', $data['agama'] ?? '') === 'Hindu')
                            >
                                Hindu
                            </option>

                            <option
                                value="Buddha"
                                @selected(old('agama', $data['agama'] ?? '') === 'Buddha')
                            >
                                Buddha
                            </option>

                            <option
                                value="Konghucu"
                                @selected(old('agama', $data['agama'] ?? '') === 'Konghucu')
                            >
                                Konghucu
                            </option>

                            <option
                                value="Lainnya"
                                @selected(old('agama', $data['agama'] ?? '') === 'Lainnya')
                            >
                                Lainnya
                            </option>

                        </select>

                        @error('agama')

                            <div class="error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                <!-- FOOTER -->

                <div class="form-footer">

                    <a
                        href="{{ route('home') }}"
                        class="btn btn-back"
                    >
                        ← Kembali
                    </a>


                    <button
                        type="submit"
                        class="btn btn-next"
                    >
                        LANJUT KE ALAMAT →
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>

</html>