
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cek Status Pendaftaran AK/I</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(ellipse at 85% 20%, rgba(0, 100, 65, .25), transparent 45%),
                linear-gradient(115deg, #303039 0%, #172d28 55%, #002c20 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 18px;
            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 760px;
            margin: auto;
        }

        .card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #08745b, #00533f 75%, #064432);
            border: 1px solid #d7c936;
            border-top: 4px solid #f5df32;
            border-radius: 25px;
            padding: 43px 55px 38px;
            text-align: center;
            box-shadow:
                0 12px 0 rgba(0, 35, 25, .65),
                0 25px 45px rgba(0, 0, 0, .35),
                0 0 25px rgba(255, 213, 35, .08);
        }

        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(
                circle at top right,
                rgba(255, 255, 255, .07),
                transparent 45%
            );
            pointer-events: none;
        }

        .content {
            position: relative;
            z-index: 1;
        }

        .icon-wrapper {
            width: 68px;
            height: 68px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: rgba(255, 219, 45, .13);
            border: 1px solid rgba(255, 222, 48, .45);
            color: #ffe64c;
        }

        .icon-wrapper svg {
            width: 34px;
            height: 34px;
        }

        h1 {
            color: #ffe23f;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .description {
            color: #f1f5f2;
            font-size: 14px;
            line-height: 1.8;
            max-width: 550px;
            margin: 0 auto 28px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #fff0a1;
            font-size: 13px;
            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
            color: #e7d75b;
            pointer-events: none;
        }

        input {
            width: 100%;
            height: 51px;
            padding: 0 48px 0 45px;
            border: 1px solid rgba(221, 215, 123, .55);
            border-radius: 10px;
            background: rgba(0, 35, 27, .35);
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: .25s;
        }

        input::placeholder {
            color: rgba(255, 255, 255, .55);
        }

        input:focus {
            border-color: #ffe34a;
            background: rgba(0, 35, 27, .55);
            box-shadow: 0 0 0 4px rgba(255, 221, 51, .12);
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #f5df65;
            cursor: pointer;
            padding: 5px;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        .submit-button {
            width: 100%;
            min-height: 52px;
            margin-top: 8px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ffdf32, #ff9f13);
            color: #263b24;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .4px;
            cursor: pointer;
            box-shadow:
                0 5px 0 #b86b08,
                0 12px 23px rgba(255, 174, 22, .25);
            transition: .25s;
        }

        .submit-button:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #ffeb54, #ffad24);
            box-shadow:
                0 7px 0 #b86b08,
                0 15px 28px rgba(255, 174, 22, .35);
        }

        .submit-button:active {
            transform: translateY(2px);
            box-shadow: 0 2px 0 #b86b08;
        }

        .button-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
        }

        .button-content svg {
            width: 18px;
            height: 18px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 27px;
            color: #ffe66a;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .back:hover {
            color: #fff;
            gap: 12px;
        }

        .back svg {
            width: 17px;
            height: 17px;
        }

        .error,
        .success {
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 19px;
            font-size: 13px;
            line-height: 1.6;
            text-align: left;
        }

        .error {
            background: #541e22;
            color: #fecaca;
            border: 1px solid #ef7777;
        }

        .success {
            background: #064b32;
            color: #bbf7d0;
            border: 1px solid #54c58a;
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            color: rgba(255, 255, 255, .65);
            font-size: 11px;
            letter-spacing: .3px;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 15px;
            }

            .card {
                padding: 33px 22px 29px;
                border-radius: 19px;
            }

            .icon-wrapper {
                width: 60px;
                height: 60px;
                margin-bottom: 16px;
            }

            h1 {
                font-size: 22px;
            }

            .description {
                font-size: 13px;
                margin-bottom: 24px;
            }

            input {
                height: 49px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">
        <div class="content">

            <!-- IKON -->
            <div class="icon-wrapper">
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7.5"></circle>
                    <path d="m16.5 16.5 4 4"></path>
                    <path d="M8.5 11h5"></path>
                    <path d="M11 8.5v5"></path>
                </svg>
            </div>

            <!-- JUDUL -->
            <h1>Cek Status Pendaftaran</h1>

            <p class="description">
                Setelah pendaftaran dikirim, pencari kerja dapat
                mengecek perkembangan pendaftaran menggunakan
                Nomor Pendaftaran dan Kode Akses.
            </p>

            <!-- ERROR -->
            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- SUCCESS -->
            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('status.cek') }}" method="POST">
                @csrf

                <!-- NOMOR PENDAFTARAN -->
                <div class="form-group">
                    <label for="nomorpendaftaran">
                        Nomor Pendaftaran
                    </label>

                    <div class="input-wrapper">

                        <svg class="input-icon"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M7 8h10M7 12h6M7 16h4"></path>
                        </svg>

                        <input
                            type="text"
                            id="nomorpendaftaran"
                            name="nomorpendaftaran"
                            value="{{ old('nomorpendaftaran') }}"
                            placeholder="Contoh: AKI-2026-000001"
                            autocomplete="off"
                            required
                        >
                    </div>
                </div>

                <!-- KODE AKSES -->
                <div class="form-group">
                    <label for="kodeakses">
                        Kode Akses
                    </label>

                    <div class="input-wrapper">

                        <svg class="input-icon"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="10" width="18" height="11" rx="2"></rect>
                            <path d="M7 10V7a5 5 0 0 1 10 0v3"></path>
                            <circle cx="12" cy="15.5" r="1"></circle>
                        </svg>

                        <input
                            type="password"
                            id="kodeakses"
                            name="kodeakses"
                            placeholder="Masukkan kode akses"
                            autocomplete="off"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan kode akses"
                            title="Tampilkan kode akses"
                        >
                            <svg id="eyeIcon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>

                    </div>
                </div>

                <!-- TOMBOL -->
                <button type="submit" class="submit-button">
                    <span class="button-content">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7.5"></circle>
                            <path d="m16.5 16.5 4 4"></path>
                        </svg>

                        CEK STATUS PENDAFTARAN
                    </span>
                </button>

            </form>

            <!-- KEMBALI -->
            <a href="{{ route('home') }}" class="back">
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M19 12H5"></path>
                    <path d="m12 19-7-7 7-7"></path>
                </svg>

                Kembali ke Beranda
            </a>

        </div>
    </div>

    <div class="footer">
        Sistem Informasi Pendaftaran Kartu AK/I
    </div>

</div>

<!-- LIHAT / SEMBUNYIKAN KODE AKSES -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('kodeakses');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        if (isPassword) {
            eyeIcon.innerHTML = `
                <path d="M3 3l18 18"></path>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.9"></path>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"></path>
            `;

            togglePassword.setAttribute('aria-label', 'Sembunyikan kode akses');
            togglePassword.setAttribute('title', 'Sembunyikan kode akses');

        } else {
            eyeIcon.innerHTML = `
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            `;

            togglePassword.setAttribute('aria-label', 'Tampilkan kode akses');
            togglePassword.setAttribute('title', 'Tampilkan kode akses');
        }
    });
</script>

</body>
</html>
