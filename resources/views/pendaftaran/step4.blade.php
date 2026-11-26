<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Step 4 - Keahlian | Sistem Informasi AK/I
    </title>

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

        .step {
            text-align: center;
        }

        .step-circle {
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

        .step.done .step-circle {
            background: linear-gradient(135deg, #34d399, #059669);
            color: #022c22;
            border: none;
            border-bottom: 4px solid #064e3b;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.5);
        }

        .step.active .step-circle {
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #1f2937;
            border: none;
            border-bottom: 4px solid #92400e;
            transform: translateY(-3px) scale(1.06);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.65);
        }

        .step-label {
            margin-top: 8px;
            font-size: 11.5px;
            color: #a7f3d0;
            font-weight: 600;
        }

        .step.done .step-label {
            color: #6ee7b7;
            font-weight: 800;
        }

        .step.active .step-label {
            color: #fde047;
            font-weight: 800;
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
        .description {
            margin: 0;
            color: #d1fae5;
            font-size: 14px;
            line-height: 1.6;
            position: relative;
            z-index: 2;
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
           FORM INPUTS
        ========================= */

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 22px;
            position: relative;
            z-index: 2;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-size: 13.5px;
            font-weight: 800;
            color: #fef08a;
            letter-spacing: 0.3px;
        }

        .required {
            color: #fb7185;
            font-weight: 900;
        }

        select,
        textarea {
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

        select option {
            background: #05261f;
            color: #ffffff;
        }

        select:focus,
        textarea:focus {
            background: rgba(2, 23, 19, 0.95);
            border-color: #fde047;
            border-bottom-color: #f59e0b;
            box-shadow: 0 0 22px rgba(251, 191, 36, 0.32);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        textarea::placeholder {
            color: rgba(167, 243, 208, 0.45);
        }

        .hint {
            margin-top: 6px;
            font-size: 12px;
            color: #6ee7b7;
        }

        .error-text {
            margin-top: 6px;
            color: #fda4af;
            font-size: 12px;
            font-weight: 600;
        }

        /* =========================
           BUTTONS 3D
        ========================= */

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

        .btn-primary {
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #1f2937;
            border-top: 2px solid #fef9c3;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.5);
        }

        .btn-primary:hover {
            box-shadow: 0 16px 34px rgba(251, 191, 36, 0.75);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.12);
            color: #ecfdf5;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: 5px solid rgba(0, 0, 0, 0.45);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .btn-danger {
            background: linear-gradient(135deg, #f43f5e 0%, #be123c 100%);
            color: #ffffff;
            border-bottom: 4px solid #881337;
            padding: 9px 16px;
            font-size: 12.5px;
            box-shadow: 0 6px 16px rgba(244, 63, 94, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #34d399 0%, #059669 100%);
            color: #022c22;
            border-top: 2px solid #a7f3d0;
            border-bottom: 6px solid #064e3b;
            box-shadow: 0 12px 26px rgba(16, 185, 129, 0.5);
        }

        .btn-success:hover {
            box-shadow: 0 16px 34px rgba(52, 211, 153, 0.75);
        }

        .btn-disabled {
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.35);
            border-bottom: 4px solid rgba(0, 0, 0, 0.4);
            cursor: not-allowed;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 32px;
            padding-top: 26px;
            border-top: 2px dashed rgba(52, 211, 153, 0.3);
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        .actions-left,
        .actions-right {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* =========================
           TABLE & BADGE
        ========================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            margin-top: 22px;
            border-radius: 16px;
            border: 1px solid rgba(52, 211, 153, 0.28);
            position: relative;
            z-index: 2;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(52, 211, 153, 0.18);
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: rgba(2, 23, 19, 0.85);
            color: #fde047;
            font-size: 13px;
            font-weight: 800;
        }

        td {
            font-size: 14px;
            color: #d1fae5;
            background: rgba(5, 38, 31, 0.45);
        }

        tbody tr:hover td {
            background: rgba(5, 38, 31, 0.85);
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(253, 224, 71, 0.18);
            border: 1px solid rgba(253, 224, 71, 0.45);
            color: #fef08a;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #a7f3d0;
            background: rgba(2, 23, 19, 0.5);
            border-radius: 16px;
            border: 1.5px dashed rgba(52, 211, 153, 0.35);
            position: relative;
            z-index: 2;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 800px) {
            .topbar-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .container {
                width: 95%;
                margin: 20px auto;
            }

            .header,
            .card {
                padding: 22px 20px;
            }

            .progress {
                grid-template-columns: repeat(2, 1fr);
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .actions-left,
            .actions-right {
                width: 100%;
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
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
            <div class="topbar-step-badge">✨ Langkah 4 dari 7</div>
        </div>
    </div>

<div class="container">


    {{-- HEADER --}}

    <div class="header">

        <h1>
            Data Keahlian
        </h1>

        <p>
            Tambahkan keahlian yang Anda miliki.
            Anda dapat menambahkan lebih dari satu keahlian.
        </p>


        {{-- PROGRESS --}}

        <div class="progress">

            <div class="step done">
                <div class="step-circle">✓</div>
                <div class="step-label">Identitas</div>
            </div>

            <div class="step done">
                <div class="step-circle">✓</div>
                <div class="step-label">Alamat</div>
            </div>

            <div class="step done">
                <div class="step-circle">✓</div>
                <div class="step-label">Pendidikan</div>
            </div>

            <div class="step active">
                <div class="step-circle">4</div>
                <div class="step-label">Keahlian</div>
            </div>

            <div class="step">
                <div class="step-circle">5</div>
                <div class="step-label">Pekerjaan</div>
            </div>

            <div class="step">
                <div class="step-circle">6</div>
                <div class="step-label">Dokumen</div>
            </div>

            <div class="step">
                <div class="step-circle">7</div>
                <div class="step-label">Konfirmasi</div>
            </div>

        </div>

    </div>


    {{-- PESAN BERHASIL --}}

    @if(session('success'))

        <div class="alert-success">

            {{ session('success') }}

        </div>

    @endif


    {{-- PESAN ERROR --}}

    @if(session('error'))

        <div class="alert-error">

            {{ session('error') }}

        </div>

    @endif


    {{-- VALIDATION ERROR --}}

    @if($errors->any())

        <div class="alert-error">

            <strong>
                Data belum dapat disimpan:
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- FORM TAMBAH KEAHLIAN --}}

    <div class="card">

        <h2>
            Tambah Keahlian
        </h2>

        <p class="description">
            Pilih keahlian yang sesuai dengan kemampuan Anda.
        </p>


        <form
            action="{{ route('pendaftaran.step4.store') }}"
            method="POST"
            style="margin-top: 22px;"
        >

            @csrf


            <div class="form-grid">


                {{-- KEAHLIAN --}}

                <div class="form-group">

                    <label for="keahlianid">

                        Keahlian

                        <span class="required">
                            *
                        </span>

                    </label>


                    <select
                        name="keahlianid"
                        id="keahlianid"
                        required
                    >

                        <option value="">

                            -- Pilih Keahlian --

                        </option>


                        @foreach($keahlian as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ old('keahlianid') == $item->id ? 'selected' : '' }}
                            >

                                {{ $item->nama }}

                            </option>

                        @endforeach

                    </select>


                    @if($keahlian->count() === 0)

                        <div class="hint">

                            Belum ada data keahlian pada Data Master.

                        </div>

                    @else

                        <div class="hint">

                            Pilih salah satu keahlian dari daftar.

                        </div>

                    @endif


                    @error('keahlianid')

                        <div class="error-text">

                            {{ $message }}

                        </div>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="form-group">

                    <label for="keterangan">

                        Keterangan

                    </label>


                    <textarea
                        name="keterangan"
                        id="keterangan"
                        maxlength="500"
                        placeholder="Contoh: Mahir, Baik, Dasar, atau keterangan lainnya."
                    >{{ old('keterangan') }}</textarea>


                    <div class="hint">

                        Keterangan bersifat opsional.

                    </div>


                    @error('keterangan')

                        <div class="error-text">

                            {{ $message }}

                        </div>

                    @enderror

                </div>


            </div>


            {{-- TOMBOL FORM --}}

            <div class="actions">

                <div class="actions-left">

                    <a
                        href="{{ route('pendaftaran.step3') }}"
                        class="btn btn-secondary"
                    >

                        ← KEMBALI KE PENDIDIKAN

                    </a>

                </div>


                <div class="actions-right">

                    <button
                        type="submit"
                        class="btn btn-primary"
                        @if($keahlian->count() === 0) disabled @endif
                    >

                        + TAMBAH KEAHLIAN

                    </button>

                </div>

            </div>


        </form>

    </div>


    {{-- DAFTAR KEAHLIAN --}}

    <div class="card">

        <h2>
            Keahlian Anda
        </h2>

        <p class="description">
            Berikut keahlian yang sudah Anda tambahkan.
        </p>


        @if(count($data) > 0)

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>
                                No
                            </th>

                            <th>
                                Keahlian
                            </th>

                            <th>
                                Keterangan
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($data as $index => $item)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>

                                    <span class="badge">

                                        {{ $item['namakeahlian'] ?? '-' }}

                                    </span>

                                </td>

                                <td>

                                    {{ $item['keterangan'] ?? '-' }}

                                </td>

                                <td>

                                    <form
                                        action="{{ route('pendaftaran.step4.remove', $index) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus keahlian ini?');"
                                    >

                                        @csrf

                                        @method('DELETE')


                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                        >

                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty" style="margin-top: 22px;">

                Belum ada keahlian yang ditambahkan.

                <br>

                Silakan tambahkan keahlian pada formulir di atas.

            </div>

        @endif


        {{-- NAVIGASI --}}

        <div class="actions">

            <div class="actions-left">

                <a
                    href="{{ route('pendaftaran.step3') }}"
                    class="btn btn-secondary"
                >

                    ← KEMBALI

                </a>

            </div>


            <div class="actions-right">

                @if(count($data) > 0)

                    <form
                        action="{{ route('pendaftaran.step4.next') }}"
                        method="POST"
                        style="display: inline;"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-success"
                        >

                            LANJUT KE PEKERJAAN →

                        </button>

                    </form>

                @else

                    <button
                        type="button"
                        class="btn btn-disabled"
                        disabled
                    >

                        TAMBAHKAN KEAHLIAN DAHULU

                    </button>

                @endif

            </div>

        </div>

    </div>


</div>

</body>

</html>