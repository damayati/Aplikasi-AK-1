<style>
    /* =====================================================
       NAVBAR DARK NEON AK/I
    ===================================================== */

    .admin-navbar {
        position: sticky;
        top: 0;
        z-index: 1000;

        height: 72px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 0 22px;

        background:
            linear-gradient(
                135deg,
                #082f26,
                #041d17
            );

        border-bottom:
            1px solid rgba(52, 211, 153, .22);

        box-shadow:
            0 10px 30px rgba(0, 0, 0, .30),
            inset 0 -1px 0 rgba(52, 211, 153, .06);
    }

    .admin-navbar::after {
        content: "";

        position: absolute;

        left: 0;
        right: 0;
        bottom: 0;

        height: 1px;

        background:
            linear-gradient(
                90deg,
                transparent,
                rgba(52, 211, 153, .45),
                rgba(253, 224, 71, .35),
                rgba(52, 211, 153, .45),
                transparent
            );
    }

    /* =====================================================
       BAGIAN KIRI
    ===================================================== */

    .navbar-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .sidebar-toggle {
        width: 40px;
        height: 40px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 11px;

        background:
            rgba(52, 211, 153, .08);

        border:
            1px solid rgba(52, 211, 153, .20);

        color: #a7f3d0;

        font-size: 20px;

        cursor: pointer;

        transition: .25s ease;
    }

    .sidebar-toggle:hover {
        background:
            rgba(52, 211, 153, .16);

        border-color:
            rgba(52, 211, 153, .55);

        color: #ffffff;

        box-shadow:
            0 0 18px rgba(52, 211, 153, .10);
    }

    .navbar-title {
        min-width: 0;
    }

    .navbar-title h1 {
        margin: 0;

        color: #ffffff;

        font-size: 18px;
        font-weight: 800;

        line-height: 1.2;
    }

    .navbar-title p {
        margin: 4px 0 0;

        color: #86efac;

        font-size: 11px;

        white-space: nowrap;
    }

    /* =====================================================
       BAGIAN KANAN
    ===================================================== */

    .navbar-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* =====================================================
       PROFILE
    ===================================================== */

    .profile-wrapper {
        position: relative;
    }

    .profile-button {
        display: flex;
        align-items: center;
        gap: 10px;

        padding: 6px 9px;

        border-radius: 14px;

        background:
            rgba(52, 211, 153, .07);

        border:
            1px solid rgba(52, 211, 153, .18);

        color: #ffffff;

        cursor: pointer;

        transition: .25s ease;
    }

    .profile-button:hover {
        background:
            rgba(52, 211, 153, .13);

        border-color:
            rgba(52, 211, 153, .42);

        box-shadow:
            0 0 20px rgba(52, 211, 153, .08);
    }

    .profile-avatar {
        width: 40px;
        height: 40px;

        flex-shrink: 0;

        border-radius: 50%;

        overflow: hidden;

        display: flex;
        align-items: center;
        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #10b981,
                #064e3b
            );

        border:
            2px solid rgba(167, 243, 208, .35);

        color: #ffffff;

        font-size: 15px;
        font-weight: 800;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;

        object-fit: cover;
    }

    .profile-text {
        text-align: left;
    }

    .profile-name {
        display: block;

        color: #ffffff;

        font-size: 12px;
        font-weight: 800;
    }

    .profile-role {
        display: block;

        margin-top: 2px;

        color: #86efac;

        font-size: 10px;
    }

    .profile-arrow {
        color: #fde047;
        font-size: 10px;
    }

    /* =====================================================
       DROPDOWN
    ===================================================== */

    .profile-dropdown {
        position: absolute;

        top: calc(100% + 12px);
        right: 0;

        width: 270px;

        padding: 15px;

        border-radius: 17px;

        background:
            linear-gradient(
                145deg,
                #0b463a,
                #05261f
            );

        border:
            1px solid rgba(52, 211, 153, .25);

        box-shadow:
            0 20px 50px rgba(0, 0, 0, .45),
            0 0 25px rgba(52, 211, 153, .08);

        opacity: 0;
        visibility: hidden;
        transform: translateY(-8px);

        transition: .22s ease;
    }

    .profile-dropdown.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .profile-dropdown-header {
        display: flex;
        align-items: center;
        gap: 12px;

        padding-bottom: 14px;

        border-bottom:
            1px solid rgba(167, 243, 208, .10);
    }

    .profile-dropdown-avatar {
        width: 50px;
        height: 50px;

        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;

        border-radius: 50%;

        background:
            linear-gradient(
                135deg,
                #10b981,
                #064e3b
            );

        border:
            2px solid rgba(167, 243, 208, .30);

        color: #ffffff;

        font-weight: 800;
    }

    .profile-dropdown-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-dropdown-name {
        color: #ffffff;

        font-size: 14px;
        font-weight: 800;
    }

    .profile-dropdown-role {
        margin-top: 3px;

        color: #86efac;

        font-size: 11px;
    }

    .profile-status {
        display: inline-flex;

        margin-top: 5px;

        padding: 4px 8px;

        border-radius: 20px;

        background:
            rgba(52, 211, 153, .10);

        color: #86efac;

        font-size: 9px;
        font-weight: 800;
    }

    .profile-actions {
        padding-top: 9px;
    }

    .profile-action {
        width: 100%;

        display: flex;
        align-items: center;
        gap: 10px;

        padding: 10px;

        border-radius: 10px;

        color: #d1fae5;

        text-decoration: none;

        font-size: 12px;

        transition: .2s ease;
    }

    .profile-action:hover {
        background:
            rgba(52, 211, 153, .10);

        color: #ffffff;
    }

    .profile-action-icon {
        width: 30px;
        height: 30px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 9px;

        background:
            rgba(52, 211, 153, .09);

        color: #34d399;
    }

    .profile-logout-form {
        margin-top: 5px;
        padding-top: 8px;

        border-top:
            1px solid rgba(167, 243, 208, .10);
    }

    .profile-logout {
        width: 100%;

        display: flex;
        align-items: center;
        gap: 10px;

        padding: 10px;

        border: none;

        border-radius: 10px;

        background: transparent;

        color: #fca5a5;

        font-size: 12px;

        cursor: pointer;

        text-align: left;

        transition: .2s ease;
    }

    .profile-logout:hover {
        background:
            rgba(127, 29, 29, .22);

        color: #fecaca;
    }

    /* =====================================================
       TOMBOL KELUAR
    ===================================================== */

    .navbar-logout {
        display: flex;
        align-items: center;
        justify-content: center;

        padding: 10px 16px;

        border-radius: 10px;

        background:
            rgba(127, 29, 29, .18);

        border:
            1px solid rgba(248, 113, 113, .25);

        color: #fecaca;

        font-size: 11px;
        font-weight: 800;

        cursor: pointer;

        transition: .2s ease;
    }

    .navbar-logout:hover {
        background:
            rgba(127, 29, 29, .32);

        border-color:
            rgba(248, 113, 113, .50);

        color: #ffffff;
    }

    /* =====================================================
       MOBILE
    ===================================================== */

    @media (max-width: 700px) {

        .admin-navbar {
            padding: 0 13px;
        }

        .navbar-title p {
            display: none;
        }

        .profile-text {
            display: none;
        }

        .profile-button {
            padding: 4px;
        }

        .navbar-logout {
            display: none;
        }

        .profile-dropdown {
            right: -5px;
            width: 250px;
        }
    }
</style>


<header class="admin-navbar">

    {{-- KIRI --}}
    <div class="navbar-left">

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Buka atau tutup sidebar"
        >
            ☰
        </button>


        <div class="navbar-title">

            @if(auth()->user()->role === 'admin')

                <h1>
                    Dashboard Admin
                </h1>

            @else

                <h1>
                    Dashboard Petugas
                </h1>

            @endif

            <p>
                Sistem Informasi Pendaftaran AK/I
            </p>

        </div>

    </div>


    {{-- KANAN --}}
    <div class="navbar-right">

        <div class="profile-wrapper">

            <button
                type="button"
                class="profile-button"
                id="profileButton"
            >

                <div class="profile-avatar">

                    @if(auth()->user()->foto)

                        <img
                            src="{{ asset('storage/' . auth()->user()->foto) }}"
                            alt="Foto Profil"
                        >

                    @else

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    @endif

                </div>


                <div class="profile-text">

                    <span class="profile-name">
                        {{ auth()->user()->name }}
                    </span>

                    <span class="profile-role">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>

                </div>


                <span class="profile-arrow">
                    ▾
                </span>

            </button>


            {{-- DROPDOWN --}}
            <div
                class="profile-dropdown"
                id="profileDropdown"
            >

                <div class="profile-dropdown-header">

                    <div class="profile-dropdown-avatar">

                        @if(auth()->user()->foto)

                            <img
                                src="{{ asset('storage/' . auth()->user()->foto) }}"
                                alt="Foto Profil"
                            >

                        @else

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        @endif

                    </div>


                    <div>

                        <div class="profile-dropdown-name">
                            {{ auth()->user()->name }}
                        </div>

                        <div class="profile-dropdown-role">
                            {{ ucfirst(auth()->user()->role) }}
                        </div>

                        <span class="profile-status">
                            ● Aktif
                        </span>

                    </div>

                </div>


                <div class="profile-actions">

                    {{-- PROFIL ADMIN --}}
                    @if(auth()->user()->role === 'admin')

                        <a
                            href="{{ route('admin.profil.index') }}"
                            class="profile-action"
                        >

                            <span class="profile-action-icon">
                                ♙
                            </span>

                            <span>
                                Profil Saya
                            </span>

                        </a>

                    {{-- PROFIL PETUGAS --}}
                    @elseif(auth()->user()->role === 'petugas')

                        <a
                            href="{{ route('petugas.profil.index') }}"
                            class="profile-action"
                        >

                            <span class="profile-action-icon">
                                ♙
                            </span>

                            <span>
                                Profil Saya
                            </span>

                        </a>

                    @endif


                    <div class="profile-logout-form">

                        <form
                            action="{{ route('logout') }}"
                            method="POST"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="profile-logout"
                            >

                                <span class="profile-action-icon">
                                    ⇥
                                </span>

                                <span>
                                    Logout
                                </span>

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>


        {{-- KELUAR --}}
        <form
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="navbar-logout"
            >
                Keluar
            </button>

        </form>

    </div>

</header>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const profileButton =
            document.getElementById('profileButton');

        const profileDropdown =
            document.getElementById('profileDropdown');

        const sidebarToggle =
            document.getElementById('sidebarToggle');

        const sidebar =
            document.getElementById('adminSidebar');


        /* ================================
           PROFILE DROPDOWN
        ================================= */

        if (profileButton && profileDropdown) {

            profileButton.addEventListener('click', function (event) {

                event.stopPropagation();

                profileDropdown.classList.toggle('show');

            });


            document.addEventListener('click', function (event) {

                if (
                    !profileDropdown.contains(event.target) &&
                    !profileButton.contains(event.target)
                ) {

                    profileDropdown.classList.remove('show');

                }

            });

        }


        /* ================================
           SIDEBAR
        ================================= */

        if (sidebarToggle && sidebar) {

            sidebarToggle.addEventListener('click', function () {

                sidebar.classList.toggle('show');

            });

        }

    });
</script>