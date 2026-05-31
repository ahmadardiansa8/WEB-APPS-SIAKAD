<style>
    :root {
        --red-dark: #B11226;
        --red-main: #D61C1C;
        --yellow-main: #FFC107;
        --yellow-soft: #FFD54F;
        --white: #ffffff;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width: 260px;
        min-height: 100vh;
        background: linear-gradient(180deg, var(--red-dark), var(--red-main));
        color: var(--white);
        position: fixed;
        top: 0;
        left: 0;
        overflow-y: auto;
    }

    /* ===== SCROLLBAR PUTIH ===== */
    .sidebar::-webkit-scrollbar {
        width: 8px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background-color: #ffffff;
        border-radius: 10px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background-color: #f1f1f1;
    }

    /* Firefox */
    .sidebar {
        scrollbar-width: thin;
        scrollbar-color: #ffffff transparent;
    }

    /* ===== HEADER ===== */
    .sidebar-header {
        padding: 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.25);
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: var(--yellow-main);
    }

    /* ===== MENU ===== */
    .sidebar-nav ul {
        list-style: none;
        padding: 12px;
        margin: 0;
    }

    .sidebar-nav ul li {
        margin-bottom: 6px;
    }

    .sidebar-nav ul li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 10px;
        color: var(--white);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .sidebar-nav ul li a i {
        width: 20px;
        font-size: 16px;
        color: var(--yellow-soft);
    }

    .sidebar-nav ul li a:hover {
        background-color: var(--yellow-main);
        color: var(--red-dark);
    }

    .sidebar-nav ul li a:hover i {
        color: var(--red-dark);
    }

    .sidebar-nav ul li a.active {
        background-color: var(--yellow-main);
        color: var(--red-dark);
        font-weight: 600;
    }

    .sidebar-nav ul li a.active i {
        color: var(--red-dark);
    }

    /* ===== LOGOUT ===== */
    .sidebar-nav ul li a.logout {
        background-color: #ff2e2e;
    }

    .sidebar-nav ul li a.logout:hover {
        background-color: #c40000;
        color: #ffffff;
    }

    .sidebar-nav ul li a.logout i {
        color: #ffffff;
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-user-cog me-2"></i> ADMIN</h2>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.dosens.index') }}"
                   class="{{ Request::routeIs('admin.dosens.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Data Dosen</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.mahasiswas.index') }}"
                   class="{{ Request::routeIs('admin.mahasiswas.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Data Mahasiswa</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.mataKuliahs.index') }}"
                   class="{{ Request::routeIs('admin.mataKuliahs.*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i>
                    <span>Mata Kuliah</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.jadwalKuliahs.index') }}"
                   class="{{ Request::routeIs('admin.jadwalKuliahs.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Jadwal Kuliah</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pengampuMataKuliah.index') }}"
                   class="{{ Request::routeIs('admin.pengampuMataKuliah.*') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i>
                    <span>Jadwal Mengajar</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.nilaiMahasiswas.index') }}"
                   class="{{ Request::routeIs('admin.nilaiMahasiswas.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Nilai Mahasiswa</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.absenDosens.index') }}"
                   class="{{ Request::routeIs('admin.absenDosens.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Presensi Dosen</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.kelolaPresensi.index') }}"
                   class="{{ Request::routeIs('admin.kelolaPresensi.*') ? 'active' : '' }}">
                    <i class="fas fa-user-check"></i>
                    <span>Presensi Mahasiswa</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.changePasswordForm') }}"
                   class="{{ Request::routeIs('admin.changePasswordForm') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>
                    <span>Ubah Password</span>
                </a>
            </li>

            <li>
                <a href="{{ route('logout') }}" class="logout"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </nav>
</div>
