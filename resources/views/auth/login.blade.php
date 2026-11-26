<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Sistem Informasi AK/I Disnakertrans Aceh Tamiang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Segoe UI', Roboto, Arial, Helvetica, sans-serif;
            background-color: #041f1a;
            /* Latar gelap bertekstur titik + pendar cahaya warna-warni menyala */
            background-image:
                radial-gradient(circle at 18% 22%, rgba(16, 185, 129, 0.35), transparent 42%),
                radial-gradient(circle at 82% 78%, rgba(245, 158, 11, 0.28), transparent 45%),
                radial-gradient(circle at 80% 18%, rgba(236, 72, 153, 0.2), transparent 38%),
                radial-gradient(rgba(255, 255, 255, 0.08) 1.5px, transparent 1.5px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 26px 26px;
            color: #ffffff;
            position: relative;
            overflow-x: hidden;
        }

        /* Ornamen cincin cahaya di latar belakang */
        body::before {
            content: "";
            position: fixed;
            width: 480px;
            height: 480px;
            border: 70px solid rgba(52, 211, 153, 0.07);
            border-radius: 50%;
            top: -160px;
            left: -160px;
            pointer-events: none;
        }

        body::after {
            content: "";
            position: fixed;
            width: 420px;
            height: 420px;
            border: 60px solid rgba(251, 191, 36, 0.07);
            border-radius: 50%;
            bottom: -150px;
            right: -150px;
            pointer-events: none;
        }

        /* =========================
           KOTAK LOGIN 3D TIMBUL & GLOWING
        ========================= */

        .login-box {
            width: 100%;
            max-width: 440px;
            background: linear-gradient(155deg, #0b463a 0%, #05261f 100%);
            padding: 40px 36px 34px;
            border-radius: 30px;
            border: 1px solid rgba(52, 211, 153, 0.4);
            border-top: 6px solid #fde047;
            border-bottom: 11px solid #021410;
            box-shadow:
                0 32px 65px rgba(0, 0, 0, 0.65),
                0 0 45px rgba(16, 185, 129, 0.35);
            position: relative;
            z-index: 2;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-box:hover {
            transform: translateY(-5px);
            box-shadow:
                0 38px 75px rgba(0, 0, 0, 0.75),
                0 0 55px rgba(253, 224, 71, 0.3);
        }

        /* Kilau kaca halus di bagian atas kartu */
        .login-box::before {
            content: "";
            position: absolute;
            top: -35%;
            left: -20%;
            width: 140%;
            height: 65%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 100%);
            transform: rotate(-7deg);
            pointer-events: none;
        }

        /* =========================
           BADGE & LOGO 3D
        ========================= */

        .agency-badge {
            display: block;
            width: fit-content;
            margin: 0 auto 20px;
            padding: 6px 16px;
            background: rgba(253, 224, 71, 0.16);
            border: 1px solid rgba(253, 224, 71, 0.55);
            color: #fef08a;
            border-radius: 30px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            box-shadow: 0 0 18px rgba(251, 191, 36, 0.3);
        }

        .logo {
            text-align: center;
            margin-bottom: 16px;
        }

        .logo-circle {
            width: 82px;
            height: 82px;
            margin: auto;
            border-radius: 24px;
            background: linear-gradient(135deg, #34d399 0%, #059669 100%);
            color: #022c22;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 0.5px;
            border-top: 2px solid #a7f3d0;
            border-bottom: 6px solid #022c22;
            box-shadow:
                0 14px 28px rgba(0, 0, 0, 0.45),
                0 0 28px rgba(52, 211, 153, 0.65);
        }

        h2 {
            text-align: center;
            margin: 14px 0 6px;
            font-size: 28px;
            font-weight: 900;
            color: #ffffff;
            text-shadow: 0 3px 12px rgba(0, 0, 0, 0.35);
        }

        h2 span {
            color: #fde047;
        }

        .subtitle {
            text-align: center;
            color: #a7f3d0;
            margin-bottom: 26px;
            font-size: 13.5px;
            line-height: 1.5;
        }

        .subtitle strong {
            display: block;
            color: #ffffff;
            font-weight: 700;
            margin-top: 2px;
        }

        /* =========================
           ALERT ERROR & SUCCESS
        ========================= */

        .error {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.25), rgba(159, 18, 57, 0.4));
            border: 1px solid #fb7185;
            border-left: 5px solid #f43f5e;
            color: #ffe4e6;
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(244, 63, 94, 0.25);
        }

        .success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.25), rgba(6, 95, 70, 0.45));
            border: 1px solid #34d399;
            border-left: 5px solid #10b981;
            color: #d1fae5;
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
        }

        /* =========================
           FORM & INPUT TIMBUL
        ========================= */

        .form-group {
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        label {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 8px;
            font-weight: 700;
            font-size: 13.5px;
            color: #fde047;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            background: rgba(2, 23, 19, 0.72);
            border: 1.5px solid rgba(52, 211, 153, 0.35);
            border-bottom: 4px solid rgba(16, 185, 129, 0.45);
            border-radius: 14px;
            font-size: 14.5px;
            color: #ffffff;
            outline: none;
            transition: all 0.25s ease;
        }

        input::placeholder {
            color: rgba(167, 243, 208, 0.45);
        }

        input:focus {
            background: rgba(2, 23, 19, 0.92);
            border-color: #fde047;
            border-bottom-color: #f59e0b;
            box-shadow: 0 0 22px rgba(251, 191, 36, 0.35);
        }

        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(52, 211, 153, 0.15);
            border: 1px solid rgba(52, 211, 153, 0.35);
            color: #6ee7b7;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            cursor: pointer;
            width: auto;
            box-shadow: none;
        }

        .toggle-pass:hover {
            background: rgba(52, 211, 153, 0.3);
            color: #ffffff;
            transform: translateY(-50%);
        }

        /* =========================
           TOMBOL MASUK 3D SUPER TIMBUL
        ========================= */

        .btn-submit {
            width: 100%;
            padding: 15px;
            margin-top: 6px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #fde047 0%, #f59e0b 100%);
            color: #1f2937;
            font-weight: 900;
            font-size: 15px;
            letter-spacing: 0.8px;
            cursor: pointer;
            border-top: 2px solid #fef9c3;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.5);
            transition: all 0.2s ease;
            position: relative;
            z-index: 2;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 34px rgba(251, 191, 36, 0.75);
        }

        .btn-submit:active {
            transform: translateY(2px);
            border-bottom-width: 2px;
        }

        /* =========================
           FOOTER KARTU & LINK KEMBALI
        ========================= */

        .security-note {
            margin-top: 20px;
            padding: 10px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px dashed rgba(167, 243, 208, 0.25);
            text-align: center;
            font-size: 12px;
            color: #a7f3d0;
        }

        .back {
            text-align: center;
            margin-top: 20px;
            position: relative;
            z-index: 2;
        }

        .back a {
            display: inline-block;
            color: #fde047;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 700;
            padding: 8px 18px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(253, 224, 71, 0.3);
            transition: all 0.25s ease;
        }

        .back a:hover {
            background: #fde047;
            color: #064e3b;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(253, 224, 71, 0.35);
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 32px 22px 28px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="agency-badge">
        🔐 Portal Petugas & Verifikator
    </div>

    <div class="logo">
        <div class="logo-circle">
            AK/I
        </div>
    </div>

    <h2>Login <span>Admin</span></h2>

    <div class="subtitle">
        Sistem Informasi Pendaftaran Kartu AK/I
        <strong>Disnakertrans Kabupaten Aceh Tamiang</strong>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">👤 Nama Admin</label>

            <div class="input-wrapper">
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama akun Admin"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="form-group">
            <label for="password">🔑 Password</label>

            <div class="input-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi Admin"
                    required
                >
                <button type="button" class="toggle-pass" onclick="togglePassword()">
                    Lihat
                </button>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            MASUK KE DASHBOARD →
        </button>
    </form>

    <div class="security-note">
        Akses khusus petugas pengelola data pencari kerja & penerbitan Kartu AK/I.
    </div>

    <div class="back">
        <a href="{{ route('home') }}">
            ← Kembali ke Beranda
        </a>
    </div>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const btn = document.querySelector('.toggle-pass');
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = 'Sembunyi';
        } else {
            input.type = 'password';
            btn.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>