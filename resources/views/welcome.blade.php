<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Informasi AK/I - Disnakertrans Aceh Tamiang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Roboto, Arial, Helvetica, sans-serif;
            background-color: #062c24;
            /* Tekstur geometris + pendar cahaya warna-warni agar latar kaya dan tidak polos */
            background-image:
                radial-gradient(circle at 10% 35%, rgba(16, 185, 129, 0.28), transparent 40%),
                radial-gradient(circle at 90% 55%, rgba(245, 158, 11, 0.24), transparent 42%),
                radial-gradient(circle at 20% 85%, rgba(236, 72, 153, 0.22), transparent 42%),
                radial-gradient(rgba(255, 255, 255, 0.07) 1.5px, transparent 1.5px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 26px 26px;
            color: #ffffff;
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           NAVBAR (GLASS & TIMBUL)
        ========================= */

        .navbar {
            width: 100%;
            background: rgba(6, 44, 36, 0.88);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(52, 211, 153, 0.25);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #34d399, #059669);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 14px;
            color: #022c22;
            border-bottom: 4px solid #064e3b;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.5);
        }

        .brand-text strong {
            display: block;
            font-size: 16px;
            color: #ffffff;
        }

        .brand-text span {
            display: block;
            font-size: 11px;
            color: #a7f3d0;
            font-weight: 500;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .nav-menu a {
            color: #d1fae5;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .nav-menu a:hover {
            background: rgba(16, 185, 129, 0.25);
            color: #fde047;
            transform: translateY(-2px);
        }

        .nav-admin {
            background: linear-gradient(135deg, #fb923c, #ea580c) !important;
            color: white !important;
            border-bottom: 4px solid #9a3412;
            box-shadow: 0 8px 18px rgba(234, 88, 12, 0.45);
        }

        .nav-admin:hover {
            background: linear-gradient(135deg, #f97316, #c2410c) !important;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(234, 88, 12, 0.65);
        }

        /* =========================
           HERO (NYAMBUNG MULUS TANPA GARIS PATAH)
        ========================= */

        .hero {
            min-height: 640px;
            background:
                radial-gradient(circle at 80% 20%, rgba(251, 191, 36, 0.22), transparent 45%),
                linear-gradient(180deg, #065f46 0%, #0d9488 45%, rgba(6, 44, 36, 0) 100%);
            color: white;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-bottom: 30px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 550px;
            height: 550px;
            border: 85px solid rgba(251, 191, 36, 0.14);
            border-radius: 50%;
            right: -170px;
            top: -170px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 65px solid rgba(52, 211, 153, 0.12);
            border-radius: 50%;
            left: -150px;
            bottom: -80px;
        }

        .hero-container {
            max-width: 1200px;
            width: 100%;
            margin: auto;
            padding: 60px 24px 40px;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 4;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 18px;
            border: 1px solid rgba(253, 224, 71, 0.75);
            background: rgba(253, 224, 71, 0.2);
            color: #fef08a;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.35);
        }

        .hero h1 {
            font-size: 46px;
            line-height: 1.18;
            margin-bottom: 18px;
            text-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
        }

        .hero h1 span {
            color: #fde047;
            text-shadow: 0 0 25px rgba(253, 224, 71, 0.45);
        }

        .hero p {
            max-width: 650px;
            color: #ecfdf5;
            font-size: 17px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        /* TOMBOL 3D SUPER TIMBUL */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 15px 28px;
            border-radius: 16px;
            font-size: 14.5px;
            font-weight: 900;
            letter-spacing: 0.5px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #1f2937;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.55);
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(251, 191, 36, 0.75);
        }

        .btn-primary:active {
            transform: translateY(2px);
            border-bottom-width: 2px;
        }

        .btn-outline {
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.85);
            border-bottom: 6px solid rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
        }

        .btn-outline:hover {
            background: #ffffff;
            color: #064e3b;
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(255, 255, 255, 0.35);
        }

        /* =========================
           HERO CARD (3D DARK GLASS TIMBUL)
        ========================= */

        .hero-card {
            background: linear-gradient(155deg, #0b463a 0%, #052821 100%);
            color: #ffffff;
            border-radius: 28px;
            padding: 32px;
            border: 1px solid rgba(52, 211, 153, 0.35);
            border-top: 6px solid #fde047;
            border-bottom: 9px solid #021713;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.55), 0 0 35px rgba(16, 185, 129, 0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hero-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 36px 70px rgba(0, 0, 0, 0.65), 0 0 45px rgba(253, 224, 71, 0.3);
        }

        .hero-card-title {
            font-weight: 800;
            color: #fde047;
            font-size: 19px;
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 2px dashed rgba(52, 211, 153, 0.3);
        }

        .flow-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 14px;
            padding: 11px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-bottom: 4px solid rgba(0, 0, 0, 0.35);
            transition: all 0.25s ease;
        }

        .flow-item:hover {
            background: rgba(16, 185, 129, 0.25);
            border-color: #34d399;
            transform: translateX(6px);
        }

        .flow-number {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border-radius: 12px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 15px;
        }

        .flow-item:nth-child(2) .flow-number { background: linear-gradient(135deg, #34d399, #059669); border-bottom: 4px solid #064e3b; box-shadow: 0 6px 14px rgba(16, 185, 129, 0.55); }
        .flow-item:nth-child(3) .flow-number { background: linear-gradient(135deg, #fbbf24, #d97706); border-bottom: 4px solid #78350f; box-shadow: 0 6px 14px rgba(245, 158, 11, 0.55); }
        .flow-item:nth-child(4) .flow-number { background: linear-gradient(135deg, #fb7185, #e11d48); border-bottom: 4px solid #881337; box-shadow: 0 6px 14px rgba(244, 63, 94, 0.55); }
        .flow-item:nth-child(5) .flow-number { background: linear-gradient(135deg, #c084fc, #7e22ce); border-bottom: 4px solid #4c1d95; box-shadow: 0 6px 14px rgba(168, 85, 247, 0.55); }
        .flow-item:nth-child(6) .flow-number { background: linear-gradient(135deg, #2dd4bf, #0f766e); border-bottom: 4px solid #134e4a; box-shadow: 0 6px 14px rgba(20, 184, 166, 0.55); }

        .flow-item strong {
            font-size: 14px;
            color: #ffffff;
            display: block;
        }

        .flow-item span {
            font-size: 12px;
            color: #a7f3d0;
        }

        /* =========================
           SECTION & JUDUL
        ========================= */

        .section {
            padding: 85px 24px;
            position: relative;
        }

        .section-container {
            max-width: 1200px;
            margin: auto;
            position: relative;
            z-index: 2;
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 55px;
        }

        .section-header small {
            display: inline-block;
            background: linear-gradient(135deg, #fde047, #f59e0b);
            color: #1f2937;
            padding: 6px 20px;
            border-radius: 30px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 12px;
            border-bottom: 3px solid #92400e;
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.45);
        }

        .section-header h2 {
            font-size: 36px;
            margin: 14px 0 12px;
            color: #ffffff;
            text-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
        }

        .section-header p {
            color: #a7f3d0;
            font-size: 15.5px;
        }

        /* =========================
           INFORMATION CARDS (3D FULL WARNA MENYALA - NOL PUTIH!)
        ========================= */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .card {
            border-radius: 28px;
            padding: 38px 30px;
            position: relative;
            overflow: hidden;
            color: #ffffff;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* Efek kilau kaca melintang di atas kartu 3D */
        .card::before {
            content: "";
            position: absolute;
            top: -40%;
            left: -20%;
            width: 140%;
            height: 75%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0) 100%);
            transform: rotate(-8deg);
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-14px) scale(1.03);
        }

        /* KARTU 1: FULL HIJAU ZAMRUD MENYALA (3D TEBAL) */
        .card:nth-child(1) {
            background: linear-gradient(145deg, #10b981 0%, #047857 100%);
            border-top: 3px solid #6ee7b7;
            border-bottom: 10px solid #022c22;
            box-shadow: 0 24px 45px rgba(0, 0, 0, 0.5), 0 0 35px rgba(16, 185, 129, 0.55);
        }
        .card:nth-child(1):hover {
            box-shadow: 0 32px 60px rgba(0, 0, 0, 0.6), 0 0 55px rgba(52, 211, 153, 0.85);
        }
        .card:nth-child(1) .card-icon {
            background: #022c22;
            color: #6ee7b7;
            border-bottom: 4px solid #34d399;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35);
        }

        /* KARTU 2: FULL ORANYE EMAS MENYALA (3D TEBAL) */
        .card:nth-child(2) {
            background: linear-gradient(145deg, #f59e0b 0%, #c2410c 100%);
            border-top: 3px solid #fde047;
            border-bottom: 10px solid #431407;
            box-shadow: 0 24px 45px rgba(0, 0, 0, 0.5), 0 0 35px rgba(245, 158, 11, 0.55);
        }
        .card:nth-child(2):hover {
            box-shadow: 0 32px 60px rgba(0, 0, 0, 0.6), 0 0 55px rgba(251, 191, 36, 0.85);
        }
        .card:nth-child(2) .card-icon {
            background: #431407;
            color: #fde047;
            border-bottom: 4px solid #fbbf24;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35);
        }

        /* KARTU 3: FULL PINK MAGENTA UNGU MENYALA (3D TEBAL) */
        .card:nth-child(3) {
            background: linear-gradient(145deg, #ec4899 0%, #9d174d 100%);
            border-top: 3px solid #f9a8d4;
            border-bottom: 10px solid #500724;
            box-shadow: 0 24px 45px rgba(0, 0, 0, 0.5), 0 0 35px rgba(236, 72, 153, 0.55);
        }
        .card:nth-child(3):hover {
            box-shadow: 0 32px 60px rgba(0, 0, 0, 0.6), 0 0 55px rgba(244, 114, 182, 0.85);
        }
        .card:nth-child(3) .card-icon {
            background: #500724;
            color: #f9a8d4;
            border-bottom: 4px solid #f472b6;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35);
        }

        .card-icon {
            width: 62px;
            height: 62px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 900;
            margin-bottom: 24px;
            position: relative;
            z-index: 2;
        }

        .card h3 {
            color: #ffffff;
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 2;
        }

        .card p {
            color: rgba(255, 255, 255, 0.94);
            font-size: 14.5px;
            position: relative;
            z-index: 2;
        }

        /* =========================
           ALUR (6 KOTAK 3D WARNA-WARNI MENYALA)
        ========================= */

        .alur-section {
            background: rgba(4, 31, 26, 0.55);
            border-top: 1px solid rgba(52, 211, 153, 0.2);
            border-bottom: 1px solid rgba(52, 211, 153, 0.2);
        }

        .alur-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 18px;
        }

        .alur-item {
            padding: 28px 14px;
            border-radius: 24px;
            text-align: center;
            position: relative;
            color: #ffffff;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .alur-item:hover {
            transform: translateY(-12px) scale(1.04);
        }

        .alur-number {
            width: 54px;
            height: 54px;
            margin: 0 auto 16px;
            border-radius: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 18px;
            background: rgba(0, 0, 0, 0.32);
            color: #ffffff;
            border-bottom: 4px solid rgba(255, 255, 255, 0.45);
        }

        /* 6 Warna Solid Menyala + Alas 3D Tebal */
        .alur-item:nth-child(1) { background: linear-gradient(145deg, #10b981, #047857); border-top: 2px solid #6ee7b7; border-bottom: 8px solid #022c22; box-shadow: 0 18px 32px rgba(0, 0, 0, 0.45), 0 0 22px rgba(16, 185, 129, 0.45); }
        .alur-item:nth-child(2) { background: linear-gradient(145deg, #14b8a6, #0f766e); border-top: 2px solid #5eead4; border-bottom: 8px solid #042f2e; box-shadow: 0 18px 32px rgba(0, 0, 0, 0.45), 0 0 22px rgba(20, 184, 166, 0.45); }
        .alur-item:nth-child(3) { background: linear-gradient(145deg, #f59e0b, #b45309); border-top: 2px solid #fde047; border-bottom: 8px solid #451a03; box-shadow: 0 18px 32px rgba(0, 0, 0, 0.45), 0 0 22px rgba(245, 158, 11, 0.45); }
        .alur-item:nth-child(4) { background: linear-gradient(145deg, #f97316, #c2410c); border-top: 2px solid #fdba74; border-bottom: 8px solid #431407; box-shadow: 0 18px 32px rgba(0, 0, 0, 0.45), 0 0 22px rgba(249, 115, 22, 0.45); }
        .alur-item:nth-child(5) { background: linear-gradient(145deg, #ec4899, #be185d); border-top: 2px solid #f9a8d4; border-bottom: 8px solid #500724; box-shadow: 0 18px 32px rgba(0, 0, 0, 0.45), 0 0 22px rgba(236, 72, 153, 0.45); }
        .alur-item:nth-child(6) { background: linear-gradient(145deg, #a855f7, #6d28d9); border-top: 2px solid #d8b4fe; border-bottom: 8px solid #2e1065; box-shadow: 0 18px 32px rgba(0, 0, 0, 0.45), 0 0 22px rgba(168, 85, 247, 0.45); }

        .alur-item h3 {
            font-size: 15.5px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .alur-item p {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.9);
        }

        /* =========================
           STATUS (KOTAK 3D MENYALA & BERDIMENSI)
        ========================= */

        .status-box {
            max-width: 840px;
            margin: auto;
            background: linear-gradient(145deg, #0d6e58 0%, #063b30 100%);
            border: 2px solid #34d399;
            border-top: 5px solid #fde047;
            border-bottom: 10px solid #021c16;
            border-radius: 28px;
            padding: 48px 36px;
            text-align: center;
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.55), 0 0 40px rgba(16, 185, 129, 0.35);
            transition: all 0.3s ease;
        }

        .status-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 36px 70px rgba(0, 0, 0, 0.65), 0 0 55px rgba(253, 224, 71, 0.4);
        }

        .status-box h2 {
            color: #fde047;
            font-size: 30px;
            margin-bottom: 12px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .status-box p {
            color: #ecfdf5;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            font-size: 15.5px;
        }

        .btn-status {
            background: linear-gradient(135deg, #fde047, #f59e0b) !important;
            color: #1f2937 !important;
            border-bottom: 6px solid #92400e;
            box-shadow: 0 12px 28px rgba(245, 158, 11, 0.55);
        }

        .btn-status:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 35px rgba(251, 191, 36, 0.8);
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #021713;
            color: white;
            padding: 40px 24px;
            border-top: 5px solid #fbbf24;
        }

        .footer-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            gap: 30px;
            align-items: center;
        }

        .footer-title {
            font-weight: bold;
            font-size: 16px;
            color: #fde047;
            margin-bottom: 5px;
        }

        .footer-text {
            font-size: 13px;
            color: #d1fae5;
        }

        .copyright {
            font-size: 13px;
            color: #a7f3d0;
            text-align: right;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1000px) {
            .nav-menu {
                display: none;
            }

            .hero-container {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: auto;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .alur-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 600px) {
            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 15px;
            }

            .section {
                padding: 55px 18px;
            }

            .alur-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .copyright {
                text-align: left;
            }
        }
    </style>
</head>

<body>

    <!-- =========================
         NAVBAR
    ========================== -->

    <nav class="navbar">
        <div class="nav-container">

            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">
                    AK/I
                </div>

                <div class="brand-text">
                    <strong>Sistem Informasi AK/I</strong>
                    <span>Disnakertrans Kabupaten Aceh Tamiang</span>
                </div>
            </a>

            <ul class="nav-menu">
                <li>
                    <a href="#beranda">Beranda</a>
                </li>

                <li>
                    <a href="#informasi">Informasi AK/I</a>
                </li>

                <li>
                    <a href="#alur">Alur Pendaftaran</a>
                </li>

                <li>
                    <a href="#status">Cek Status</a>
                </li>

                <li>
                    <a href="{{ route('pendaftaran') }}">Pendaftaran AK/I</a>
                </li>

                <li>
                    <a href="{{ route('login') }}" class="nav-admin">
                        Login 
                    </a>
                </li>
            </ul>

        </div>
    </nav>


    <!-- =========================
         HERO
    ========================== -->

    <section class="hero" id="beranda">

        <div class="hero-container">

            <div>

                <div class="hero-badge">
                    ✨ Pelayanan Pendaftaran Pencari Kerja
                </div>

                <h1>
                    Pendaftaran
                    <span>Kartu AK/I</span>
                    Secara Online
                </h1>

                <p>
                    Sistem Informasi Pendaftaran Kartu Tanda Bukti
                    Pendaftaran Pencari Kerja untuk membantu proses
                    pendaftaran, pemeriksaan data, hingga penerbitan AK/I
                    secara lebih mudah dan teratur.
                </p>

                <div class="hero-buttons">

                    <a href="{{ route('pendaftaran') }}"
                       class="btn btn-primary">
                        DAFTAR AK/I
                    </a>

                    <a href="#status"
                       class="btn btn-outline">
                        CEK STATUS
                    </a>

                </div>

            </div>


            <div class="hero-card">

                <div class="hero-card-title">
                    Alur Singkat Pendaftaran
                </div>

                <div class="flow-item">
                    <div class="flow-number">1</div>
                    <div>
                        <strong>Isi Formulir</strong>
                        <span>Lengkapi data diri pendaftar</span>
                    </div>
                </div>

                <div class="flow-item">
                    <div class="flow-number">2</div>
                    <div>
                        <strong>Upload Foto & Dokumen</strong>
                        <span>Masukkan foto dan dokumen yang diperlukan</span>
                    </div>
                </div>

                <div class="flow-item">
                    <div class="flow-number">3</div>
                    <div>
                        <strong>Konfirmasi Data</strong>
                        <span>Periksa kembali data sebelum dikirim</span>
                    </div>
                </div>

                <div class="flow-item">
                    <div class="flow-number">4</div>
                    <div>
                        <strong>Verifikasi Admin</strong>
                        <span>Data diperiksa oleh Admin</span>
                    </div>
                </div>

                <div class="flow-item">
                    <div class="flow-number">5</div>
                    <div>
                        <strong>AK/I Terbit</strong>
                        <span>AK/I dapat dilihat, diunduh dan dicetak</span>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         INFORMASI
    ========================== -->

    <section class="section" id="informasi">

        <div class="section-container">

            <div class="section-header">

                <small>Informasi</small>

                <h2>
                    Sistem Informasi AK/I
                </h2>

                <p>
                    Layanan pendaftaran Kartu Tanda Bukti Pendaftaran
                    Pencari Kerja secara terstruktur melalui sistem.
                </p>

            </div>


            <div class="cards">

                <div class="card">

                    <div class="card-icon">
                        01
                    </div>

                    <h3>
                        Pendaftaran Online
                    </h3>

                    <p>
                        Pencari kerja dapat mengisi data pendaftaran
                        secara online tanpa harus melakukan login.
                    </p>

                </div>


                <div class="card">

                    <div class="card-icon">
                        02
                    </div>

                    <h3>
                        Pemeriksaan Data
                    </h3>

                    <p>
                        Data yang dikirim akan diperiksa oleh Admin
                        sebelum AK/I diterbitkan.
                    </p>

                </div>


                <div class="card">

                    <div class="card-icon">
                        03
                    </div>

                    <h3>
                        AK/I Digital
                    </h3>

                    <p>
                        Setelah diterbitkan, AK/I dapat dilihat,
                        diunduh dan dicetak melalui sistem.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         ALUR PENDAFTARAN
    ========================== -->

    <section class="section alur-section" id="alur">

        <div class="section-container">

            <div class="section-header">

                <small>Proses</small>

                <h2>
                    Alur Pendaftaran AK/I
                </h2>

                <p>
                    Ikuti tahapan pendaftaran sampai AK/I diterbitkan.
                </p>

            </div>


            <div class="alur-grid">

                <div class="alur-item">
                    <div class="alur-number">1</div>
                    <h3>Daftar</h3>
                    <p>Mulai pendaftaran AK/I.</p>
                </div>

                <div class="alur-item">
                    <div class="alur-number">2</div>
                    <h3>Isi Data</h3>
                    <p>Lengkapi formulir.</p>
                </div>

                <div class="alur-item">
                    <div class="alur-number">3</div>
                    <h3>Upload</h3>
                    <p>Foto dan dokumen.</p>
                </div>

                <div class="alur-item">
                    <div class="alur-number">4</div>
                    <h3>Konfirmasi</h3>
                    <p>Periksa data.</p>
                </div>

                <div class="alur-item">
                    <div class="alur-number">5</div>
                    <h3>Verifikasi</h3>
                    <p>Data diperiksa Admin.</p>
                </div>

                <div class="alur-item">
                    <div class="alur-number">6</div>
                    <h3>AK/I Terbit</h3>
                    <p>AK/I siap dilihat.</p>
                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         CEK STATUS
    ========================== -->

    <section class="section" id="status">

        <div class="section-container">

            <div class="status-box">

                <h2>
                    Cek Status Pendaftaran
                </h2>

                <p>
                    Setelah pendaftaran dikirim, pencari kerja dapat
                    mengecek perkembangan pendaftaran menggunakan
                    Nomor Pendaftaran dan Kode Akses.
                </p>

                <a href="{{ route('status') }}"
                   class="btn btn-status">
                    CEK STATUS PENDAFTARAN
                </a>

            </div>

        </div>

    </section>


    <!-- =========================
         FOOTER
    ========================== -->

    <footer>

        <div class="footer-container">

            <div>

                <div class="footer-title">
                    Sistem Informasi AK/I
                </div>

                <div class="footer-text">
                    Dinas Tenaga Kerja dan Transmigrasi
                    Kabupaten Aceh Tamiang
                </div>

            </div>

            <div class="copyright">
                &copy; {{ date('Y') }}
                Sistem Informasi AK/I
            </div>

        </div>

    </footer>

</body>
</html>