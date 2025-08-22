<style>
    /* Sidebar heading */
    .nav .nav-heading {
        font-size: 12px;
        text-transform: uppercase;
        color: #6c7b95;
        font-weight: 600;
        margin: 12px 0 6px 20px;
    }

    /* Sidebar link */
    .nav .nav-link {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #495057;
        font-weight: 500;
        padding: 10px 20px;
        transition: all 0.3s ease;
        border-radius: 8px;
    }

    .nav .nav-link:hover {
        background-color: rgba(0, 123, 255, 0.1);
        color: #007bff;
    }

    .nav .nav-link.active {
        background-color: #007bff;
        color: #fff !important;
        box-shadow: 0 0.25rem 0.75rem rgba(0, 123, 255, .2);
    }

    .menu-icon {
        font-size: 1.2rem;
        min-width: 20px;
    }

    /* Collapse arrow */
    .menu-arrow {
        margin-left: auto;
        transition: transform 0.3s ease;
    }

    .collapse.show+.nav-link .menu-arrow {
        transform: rotate(90deg);
    }

    /* Submenu */
    .sub-menu .nav-link {
        padding-left: 40px;
        font-size: 0.95rem;
    }

    /* Sidebar panel */
    .settings-panel {
        width: 280px;
        padding: 15px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    /* Theme circles */
    .sidebar-bg-options .img-ss {
        width: 25px;
        height: 25px;
        border: 2px solid #ddd;
    }

    .color-tiles .tiles {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        margin: 3px;
        cursor: pointer;
        display: inline-block;
    }

    /* Sidebar link hover & active styling */
    .sidebar .nav-link {
        color: #495057;
        transition: all 0.3s ease;
        font-weight: 500;
        position: relative;
    }

    .sidebar .nav-link:hover {
        background-color: rgba(0, 123, 255, 0.1);
        color: #007bff;
        border-radius: 8px;
    }

    .sidebar .nav-link.active {
        background-color: #007bff;
        color: #fff;
        border-radius: 8px;
    }

    /* Submenu items */
    .sidebar .sub-menu .nav-link {
        padding-left: 2.5rem;
        font-size: 0.95rem;
        color: #6c757d;
    }

    .sidebar .sub-menu .nav-link.active {
        color: #007bff;
        font-weight: 600;
    }

    /* Menu arrow animation */
    .sidebar .menu-arrow {
        transition: transform 0.3s ease;
    }

    .sidebar .collapse.show+.nav-link .menu-arrow,
    .sidebar .nav-link[aria-expanded="true"] .menu-arrow {
        transform: rotate(90deg);
    }

    /* Icon style */
    .sidebar .menu-icon {
        font-size: 1.2rem;
        margin-right: 0.8rem;
    }
</style>

<div class="theme-setting-wrapper">
    <div id="settings-trigger"><i class="ti-settings"></i></div>
    <div id="theme-settings" class="settings-panel">
        <i class="settings-close ti-close"></i>
        <p class="settings-heading">SIDEBAR SKINS</p>
        <div class="sidebar-bg-options selected" id="sidebar-light-theme">
            <div class="img-ss rounded-circle bg-light border me-2"></div> Light
        </div>
        <div class="sidebar-bg-options" id="sidebar-dark-theme">
            <div class="img-ss rounded-circle bg-dark border me-2"></div> Dark
        </div>
        <p class="settings-heading mt-3">HEADER SKINS</p>
        <div class="color-tiles">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default"></div>
        </div>
    </div>
</div>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        {{-- Dashboard --}}
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'admin.home' ? 'active' : '' }}"
                href="{{ route('admin.home') }}">
                <i class="icon-grid menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'admin.user-manajemen' ? 'active' : '' }}"
                href="{{ route('admin.user-manajemen') }}">
                <i class="icon-grid menu-icon"></i>
                <span class="menu-title">Manajemen User</span>
            </a>
        </li>

        {{-- Data Kegiatan (Dropdown) --}}
        @php
        $kegiatanRoutes = ['kegiatan', 'materi'];
        $isKegiatanActive = in_array(Route::currentRouteName(), $kegiatanRoutes);
        @endphp
        <li class="nav-item">
            <a class="nav-link {{ $isKegiatanActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                href="#kegiatanMenu" aria-expanded="{{ $isKegiatanActive ? 'true' : 'false' }}"
                aria-controls="kegiatanMenu">
                <i class="icon-layout menu-icon"></i>
                <span class="menu-title">Data Kegiatan</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse {{ $isKegiatanActive ? 'show' : '' }}" id="kegiatanMenu">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'kegiatan' ? 'active' : '' }}"
                            href="{{ route('kegiatan') }}">Kegiatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'materi' ? 'active' : '' }}"
                            href="{{ route('materi') }}">Materi</a>
                    </li>
                </ul>
            </div>
        </li>

        {{-- Lagu Cipta --}}
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'lagu_cipta' ? 'active' : '' }}"
                href="{{ route('lagu_cipta') }}">
                <i class="mdi mdi-music-circle menu-icon"></i>
                <span class="menu-title">Lagu Cipta</span>
            </a>
        </li>

        {{-- Dokumentasi --}}
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'dokumentasi' ? 'active' : '' }}"
                href="{{ route('dokumentasi') }}">
                <i class="mdi mdi-camera-enhance menu-icon"></i>
                <span class="menu-title">Dokumentasi</span>
            </a>
        </li>

        {{-- Notifikasi --}}
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'notifikasi' ? 'active' : '' }}"
                href="{{ route('notifikasi') }}">
                <i class="mdi mdi-bell-plus menu-icon"></i>
                <span class="menu-title">Notifikasi</span>
            </a>
        </li>

        {{-- Data Anggota --}}
        <!-- <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'anggota' ? 'active' : '' }}"
                href="{{ route('anggota') }}">
                <i class="mdi mdi-account-check menu-icon"></i>
                <span class="menu-title">Data Anggota</span>
            </a>
        </li> -->

        @php
        $anggotaPaduanRoutes = ['Anggota', 'Pendaftar Baru', 'Pendaftaran'];
        $isAnggotaPaduanActive = in_array(Route::currentRouteName(), $anggotaPaduanRoutes);
        @endphp
        <li class="nav-item">
            <a class="nav-link {{ $isAnggotaPaduanActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                href="#anggotaPaduanMenu" aria-expanded="{{ $isAnggotaPaduanActive ? 'true' : 'false' }}"
                aria-controls="anggotaPaduanMenu">
                <i class="mdi mdi-account-check menu-icon"></i>
                <span class="menu-title">Data Anggota</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse {{ $isAnggotaPaduanActive ? 'show' : '' }}" id="anggotaPaduanMenu">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'Anggota' ? 'active' : '' }}"
                            href="{{ route('anggota') }}">Anggota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'Pendaftar Baru' ? 'active' : '' }}"
                            href="{{ route('admin.pendaftar-baru') }}">Pendaftar Baru</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() === 'Pendaftar Baru' ? 'active' : '' }}"
                            href="/admin/pendaftaran/setting">Pendaftaran</a>
                    </li>
                </ul>
            </div>
        </li>

        {{-- Data Divisi --}}
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'devisi' ? 'active' : '' }}"
                href="{{ route('devisi') }}">
                <i class="mdi mdi-account-check menu-icon"></i>
                <span class="menu-title">Data Divisi</span>
            </a>
        </li>

        {{-- Struktur UKM --}}
        <li class="nav-item">
            <a class="nav-link {{ Route::currentRouteName() === 'struktur' ? 'active' : '' }}"
                href="{{ route('struktur') }}">
                <i class="mdi mdi-account-check menu-icon"></i>
                <span class="menu-title">Struktur UKM</span>
            </a>
        </li>

    </ul>
</nav>