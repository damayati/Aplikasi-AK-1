
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cek Status Pendaftaran AK/I</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f8fc;
            color: #1e293b;
        }

        .container {
            max-width: 700px;
            margin: 70px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 40px;
            border: 1px solid #e5e7eb;
            text-align: center;
        }

        h1 {
            color: #123b69;
            margin-bottom: 10px;
        }

        p {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #123b69;
            color: white;
            border: 0;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #123b69;
            text-decoration: none;
            font-size: 14px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            text-align: left;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            text-align: left;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <h1>Cek Status Pendaftaran</h1>

        <p>
            Masukkan Nomor Pendaftaran dan Kode Akses
            untuk melihat status pendaftaran AK/I.
        </p>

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

        <form action="{{ route('status.cek') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nomor Pendaftaran</label>

                <input
                    type="text"
                    name="nomorpendaftaran"
                    value="{{ old('nomorpendaftaran') }}"
                    placeholder="Contoh: AKI-2026-000001"
                    required
                >
            </div>

            <div class="form-group">
                <label>Kode Akses</label>

                <input
                    type="password"
                    name="kodeakses"
                    placeholder="Masukkan kode akses"
                    required
                >
            </div>

            <button type="submit">
                CEK STATUS
            </button>
        </form>

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke Beranda
        </a>

    </div>
</div>

</body>
</html>
