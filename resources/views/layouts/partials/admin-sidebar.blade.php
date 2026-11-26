<aside class="admin-sidebar" id="adminSidebar">

<style>

/* =========================================================
   SIDEBAR CARD STYLE
========================================================= */

.admin-sidebar {
    position: fixed;

    top: 0;
    left: 0;

    width: 260px;
    height: 100vh;

    z-index: 1000;

    overflow-y: auto;
    overflow-x: hidden;

    padding-bottom: 25px;

    background:
        radial-gradient(
            circle at 50% 0%,
            rgba(255, 193, 7, .07),
            transparent 28%
        ),
        radial-gradient(
            circle at 0% 55%,
            rgba(168, 85, 247, .07),
            transparent 30%
        ),
        linear-gradient(
            160deg,
            #14251f 0%,
            #101b1b 45%,
            #0d1518 100%
        );

    border-right:
        1px solid rgba(255, 255, 255, .08);

    box-shadow:
        10px 0 35px rgba(0, 0, 0, .30);

    scrollbar-width: thin;

    scrollbar-color:
        rgba(255, 193, 7, .45)
        transparent;
}


/* =========================================================
   SCROLLBAR
========================================================= */

.admin-sidebar::-webkit-scrollbar {
    width: 5px;
}

.admin-sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.admin-sidebar::-webkit-scrollbar-thumb {
    background:
        linear-gradient(
            #facc15,
            #a855f7
        );

    border-radius: 20px;
}


/* =========================================================
   BRAND
========================================================= */

.sidebar-brand {
    position: relative;

    min-height: 102px;

    display: flex;
    align-items: center;

    gap: 13px;

    padding: 18px;

    background:
        linear-gradient(
            145deg,
            #182d26,
            #12221f
        );

    border-bottom:
        1px solid rgba(255, 255, 255, .07);
}


/* garis emas */

.sidebar-brand::after {
    content: "";

    position: absolute;

    left: 18px;
    right: 18px;
    bottom: 0;

    height: 2px;

    background:
        linear-gradient(
            90deg,
            #facc15,
            #fb923c,
            #a855f7,
            transparent
        );

    opacity: .9;
}


/* =========================================================
   LOGO
========================================================= */

.brand-logo {
    position: relative;

    width: 46px;
    height: 46px;

    flex: 0 0 46px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background:
        linear-gradient(
            145deg,
            #f59e0b,
            #d97706
        );

    border:
        1px solid rgba(253, 224, 71, .50);

    color: #fff;

    font-size: 14px;

    font-weight: 950;

    box-shadow:
        0 7px 18px rgba(245, 158, 11, .25),
        inset 0 1px 0 rgba(255, 255, 255, .25);
}


/* =========================================================
   BRAND TEXT
========================================================= */

.brand-text {
    display: flex;

    flex-direction: column;

    gap: 4px;

    min-width: 0;
}

.brand-text strong {
    color: #ffffff;

    font-size: 14px;

    font-weight: 900;

    line-height: 1.25;
}

.brand-text small {
    color: #cbd5d1;

    font-size: 10px;

    font-weight: 600;

    line-height: 1.4;
}


/* =========================================================
   NAV
========================================================= */

.sidebar-menu {
    padding: 13px 11px 25px;
}


/* =========================================================
   MENU HEADING
========================================================= */

.menu-heading {
    display: flex;

    align-items: center;

    gap: 8px;

    margin:
        18px 7px 9px;

    color: #f5c842;

    font-size: 9px;

    font-weight: 900;

    letter-spacing: 1.35px;
}

.menu-heading::after {
    content: "";

    flex: 1;

    height: 1px;

    background:
        linear-gradient(
            90deg,
            rgba(250, 204, 21, .28),
            transparent
        );
}


/* =========================================================
   SEMUA MENU = CARD
========================================================= */

.admin-sidebar .menu-link {
    position: relative;

    width: 100%;

    min-height: 46px;

    display: flex;

    align-items: center;

    gap: 11px;

    margin: 6px 0;

    padding: 8px 10px;

    border-radius: 13px;

    background:
        linear-gradient(
            145deg,
            rgba(255, 255, 255, .055),
            rgba(255, 255, 255, .025)
        );

    border:
        1px solid rgba(255, 255, 255, .10);

    color: #e8eeee;

    text-decoration: none;

    font-size: 12px;

    font-weight: 750;

    cursor: pointer;

    box-shadow:
        0 5px 13px rgba(0, 0, 0, .16),
        inset 0 1px 0 rgba(255, 255, 255, .035);

    transition:
        .25s ease;
}


/* =========================================================
   ICON BOX
========================================================= */

.admin-sidebar .menu-icon {
    width: 30px;
    height: 30px;

    flex: 0 0 30px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 9px;

    background:
        rgba(255, 255, 255, .065);

    border:
        1px solid rgba(255, 255, 255, .10);

    color: #f8fafc;

    font-size: 14px;

    font-weight: 900;

    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, .08);

    transition:
        .25s ease;
}


/* =========================================================
   MENU HOVER
========================================================= */

.admin-sidebar .menu-link:hover {

    transform: translateX(3px);

    color: #ffffff;

    background:
        linear-gradient(
            145deg,
            rgba(255, 193, 7, .13),
            rgba(168, 85, 247, .09)
        );

    border-color:
        rgba(250, 204, 21, .25);

    box-shadow:
        0 9px 22px rgba(0, 0, 0, .25),
        0 0 15px rgba(250, 204, 21, .04);
}


.admin-sidebar .menu-link:hover .menu-icon {

    background:
        linear-gradient(
            145deg,
            rgba(250, 204, 21, .22),
            rgba(168, 85, 247, .16)
        );

    border-color:
        rgba(250, 204, 21, .30);

    color: #fde68a;

    transform: scale(1.05);
}


/* =========================================================
   ACTIVE MENU
========================================================= */

.admin-sidebar .menu-link.active {

    background:
        linear-gradient(
            135deg,
            #4b3210,
            #3a2413 48%,
            #301b36 100%
        );

    border:
        1px solid rgba(250, 204, 21, .45);

    color: #ffffff;

    box-shadow:
        0 10px 25px rgba(0, 0, 0, .30),
        0 0 22px rgba(250, 204, 21, .07),
        inset 0 1px 0 rgba(255, 255, 255, .08);
}


/* garis aktif kiri */

.admin-sidebar .menu-link.active::before {

    content: "";

    position: absolute;

    left: -1px;

    top: 8px;
    bottom: 8px;

    width: 3px;

    border-radius: 0 5px 5px 0;

    background:
        linear-gradient(
            #fde047,
            #fb923c
        );

    box-shadow:
        0 0 10px rgba(250, 204, 21, .60);
}


/* icon aktif */

.admin-sidebar .menu-link.active .menu-icon {

    background:
        linear-gradient(
            145deg,
            #f59e0b,
            #c2410c
        );

    border-color:
        rgba(253, 224, 71, .45);

    color: #ffffff;

    box-shadow:
        0 5px 14px rgba(245, 158, 11, .25);
}


/* =========================================================
   WARNA KHUSUS BERDASARKAN MENU
========================================================= */

/* menu pendaftaran */

.admin-sidebar .menu-heading:nth-of-type(2)
~ .menu-link:nth-of-type(2) .menu-icon {
    color: #67e8f9;
}


/* =========================================================
   LOGOUT CARD
========================================================= */

.admin-sidebar .logout-link {

    margin-top: 16px;

    background:
        linear-gradient(
            145deg,
            rgba(127, 29, 29, .20),
            rgba(76, 5, 25, .15)
        );

    border-color:
        rgba(251, 113, 133, .17);

    color: #fecdd3;
}


.admin-sidebar .logout-link .menu-icon {

    background:
        rgba(244, 63, 94, .12);

    border-color:
        rgba(251, 113, 133, .20);

    color: #fb7185;
}


.admin-sidebar .logout-link:hover {

    background:
        linear-gradient(
            145deg,
            rgba(159, 18, 57, .30),
            rgba(127, 29, 29, .22)
        );

    border-color:
        rgba(251, 113, 133, .35);

    color: #ffffff;
}


/* =========================================================
   FORM LOGOUT
========================================================= */

.admin-sidebar form {
    margin: 0;
    padding: 0;
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 900px) {

    .admin-sidebar {

        transform:
            translateX(-100%);

        transition:
            transform .3s ease;
    }

    .admin-sidebar.open {

        transform:
            translateX(0);
    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .admin-sidebar *,
    .admin-sidebar {
        transition: none !important;
    }

}

</style>


{{-- =========================================================
     BRAND
========================================================= --}}

<div class="sidebar-brand">

    <div class="brand-logo">
        AK/I
    </div>

    <div class="brand-text">

        <strong>
            Sistem Informasi
        </strong>

        <small>
            Pendaftaran Pencari Kerja
        </small>

    </div>

</div>


{{-- =========================================================
     MENU
========================================================= --}}

<nav class="sidebar-menu">


    {{-- UTAMA --}}

    <div class="menu-heading">
        UTAMA
    </div>


    @if(auth()->user()->role === 'admin')

        <a
            href="{{ route('admin.dashboard') }}"
            class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
        >

            <span class="menu-icon">▦</span>

            <span>Dashboard</span>

        </a>

    @else

        <a
            href="{{ route('petugas.dashboard') }}"
            class="menu-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
        >

            <span class="menu-icon">▦</span>

            <span>Dashboard</span>

        </a>

    @endif


    {{-- PENDAFTARAN --}}

    <div class="menu-heading">
        PENDAFTARAN
    </div>


    <a
        href="{{ route('admin.pendaftar.index') }}"
        class="menu-link {{ request()->routeIs('admin.pendaftar.index', 'admin.pendaftar.show', 'admin.pendaftar.dokumen*') ? 'active' : '' }}"
    >

        <span class="menu-icon">♧</span>

        <span>Semua Pendaftar</span>

    </a>


    <a
        href="{{ route('admin.pendaftar.menunggu') }}"
        class="menu-link {{ request()->routeIs('admin.pendaftar.menunggu') ? 'active' : '' }}"
    >

        <span class="menu-icon">◷</span>

        <span>Menunggu Verifikasi</span>

    </a>


    <a
        href="{{ route('admin.pendaftar.perbaikan') }}"
        class="menu-link {{ request()->routeIs('admin.pendaftar.perbaikan') ? 'active' : '' }}"
    >

        <span class="menu-icon">✎</span>

        <span>Perlu Perbaikan</span>

    </a>


    <a
        href="{{ route('admin.pendaftar.ditolak') }}"
        class="menu-link {{ request()->routeIs('admin.pendaftar.ditolak') ? 'active' : '' }}"
    >

        <span class="menu-icon">⊗</span>

        <span>Ditolak</span>

    </a>


    {{-- PENERBITAN AK/I --}}

    <div class="menu-heading">
        PENERBITAN AK/I
    </div>


    <a
        href="{{ route('admin.pendaftar.menungguPenerbitan') }}"
        class="menu-link {{ request()->routeIs('admin.pendaftar.menungguPenerbitan') ? 'active' : '' }}"
    >

        <span class="menu-icon">⌛</span>

        <span>Menunggu Penerbitan</span>

    </a>


    <a
        href="{{ route('admin.pendaftar.terbit') }}"
        class="menu-link {{ request()->routeIs('admin.pendaftar.terbit') ? 'active' : '' }}"
    >

        <span class="menu-icon">✓</span>

        <span>Semua AK/I Terbit</span>

    </a>


    {{-- LAPORAN --}}

    <div class="menu-heading">
        LAPORAN
    </div>


    <a
        href="{{ route('admin.laporan.index') }}"
        class="menu-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
    >

        <span class="menu-icon">▤</span>

        <span>Laporan Pendaftaran</span>

    </a>


    <a
        href="{{ route('admin.laporan-aki.index') }}"
        class="menu-link {{ request()->routeIs('admin.laporan-aki.*') ? 'active' : '' }}"
    >

        <span class="menu-icon">▥</span>

        <span>Laporan AK/I</span>

    </a>


    @if(auth()->user()->role === 'admin')

        <a
            href="{{ route('admin.rekap-statistik.index') }}"
            class="menu-link {{ request()->routeIs('admin.rekap-statistik.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">▧</span>

            <span>Rekap &amp; Statistik</span>

        </a>

    @endif


    {{-- DATA MASTER --}}

    @if(auth()->user()->role === 'admin')

        <div class="menu-heading">
            DATA MASTER
        </div>


        <a
            href="{{ route('admin.pendidikan.index') }}"
            class="menu-link {{ request()->routeIs('admin.pendidikan.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">▣</span>

            <span>Pendidikan</span>

        </a>


        <a
            href="{{ route('admin.jurusan.index') }}"
            class="menu-link {{ request()->routeIs('admin.jurusan.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">▣</span>

            <span>Jurusan</span>

        </a>


        <a
            href="{{ route('admin.keahlian.index') }}"
            class="menu-link {{ request()->routeIs('admin.keahlian.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">▣</span>

            <span>Keahlian</span>

        </a>


        <a
            href="{{ route('admin.agama.index') }}"
            class="menu-link {{ request()->routeIs('admin.agama.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">▣</span>

            <span>Agama</span>

        </a>

    @endif


    {{-- SISTEM --}}

    <div class="menu-heading">
        SISTEM
    </div>


    @if(auth()->user()->role === 'admin')

        <a
            href="{{ route('admin.profil.index') }}"
            class="menu-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">♙</span>

            <span>Profil Admin</span>

        </a>


        <a
            href="{{ route('admin.pengguna.index') }}"
            class="menu-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">♙</span>

            <span>Kelola Pengguna</span>

        </a>


        <a
            href="{{ route('admin.log-aktivitas.index') }}"
            class="menu-link {{ request()->routeIs('admin.log-aktivitas.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">☰</span>

            <span>Log Aktivitas</span>

        </a>

    @else

        <a
            href="{{ route('petugas.profil.index') }}"
            class="menu-link {{ request()->routeIs('petugas.profil.*') ? 'active' : '' }}"
        >

            <span class="menu-icon">♙</span>

            <span>Profil Petugas</span>

        </a>

    @endif


    {{-- LOGOUT --}}

    <form
        action="{{ route('logout') }}"
        method="POST"
    >

        @csrf

        <button
            type="submit"
            class="menu-link logout-link"
        >

            <span class="menu-icon">
                ⇥
            </span>

            <span>
                Logout
            </span>

        </button>

    </form>


</nav>

</aside>