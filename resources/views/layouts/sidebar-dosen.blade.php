<style>
    :root {
        --dosen-red-dark: #8B0000;
        --dosen-red-main: #C62828;
        --dosen-yellow-main: #FFB300;
        --dosen-yellow-soft: #FFD54F;
        --white: #ffffff;
    }

    /* ===== SIDEBAR DOSEN ===== */
    .sidebar-dosen {
        width: 260px;
        min-height: 100vh;
        background: linear-gradient(180deg, var(--dosen-red-dark), var(--dosen-red-main));
        color: var(--white);
        position: fixed;
        top: 0;
        left: 0;
        overflow-y: auto;
    }

    /* ===== SCROLLBAR ===== */
    .sidebar-dosen::-webkit-scrollbar {
        width: 8px;
    }

    .sidebar-dosen::-webkit-scrollbar-thumb {
        background: #ffffff;
        border-radius: 10px;
    }

    .sidebar-dosen {
        scrollbar-width: thin;
        scrollbar-color: #ffffff transparent;
    }

    /* ===== HEADER ===== */
    .sidebar-dosen .sidebar-header {
        padding: 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,.25);
    }

    .sidebar-dosen .sidebar-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: var(--dosen-yellow-main);
    }

    /* ===== MENU ===== */
    .sidebar-dosen .sidebar-nav ul {
        list-style: none;
        padding: 12px;
        margin: 0;
    }

    .sidebar-dosen .sidebar-nav ul li {
        margin-bottom: 6px;
    }

    .sidebar-dosen .sidebar-nav ul li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 10px;
        color: var(--white);
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .sidebar-dosen .sidebar-nav ul li a i {
        width: 20px;
        font-size: 16px;
        color: var(--dosen-yellow-soft);
    }

    .sidebar-dosen .sidebar-nav ul li a:hover {
        background: var(--dosen-yellow-main);
        color: var(--dosen-red-dark);
    }

    .sidebar-dosen .sidebar-nav ul li a:hover i {
        color: var(--dosen-red-dark);
    }

    .sidebar-dosen .sidebar-nav ul li a.active {
        background: var(--dosen-yellow-main);
        color: var(--dosen-red-dark);
        font-weight: 600;
    }

    .sidebar-dosen .sidebar-nav ul li a.active i {
        color: var(--dosen-red-dark);
    }

    /* ===== LOGOUT ===== */
    .sidebar-dosen .sidebar-nav ul li a.logout {
        background: #ff2e2e;
    }

    .sidebar-dosen .sidebar-nav ul li a.logout:hover {
        background: #c40000;
        color: #fff;
    }

    .sidebar-dosen .sidebar-nav ul li a.logout i {
        color: #fff;
    }
</style>

<div class="sidebar-dosen">
  <div class="sidebar-header">
    <h2><i class="fas fa-chalkboard-teacher me-2"></i> DOSEN</h2>
  </div>

  <nav class="sidebar-nav">
    <ul>
      <li>
        <a href="{{ route('dosen.dashboard') }}"
          class="{{ Request::routeIs('dosen.dashboard') ? 'active' : '' }}">
          <i class="fas fa-tachometer-alt"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li>
        <a href="{{ route('dosen.lihatJadwalMengajar') }}"
          class="{{ Request::routeIs('dosen.lihatJadwalMengajar') ? 'active' : '' }}">
          <i class="fas fa-calendar-check"></i>
          <span>Jadwal Mengajar</span>
        </a>
      </li>

      <li>
        <a href="{{ route('dosen.kelolaNilaiMahasiswa') }}"
          class="{{ Request::routeIs('dosen.kelolaNilaiMahasiswa') ? 'active' : '' }}">
          <i class="fas fa-edit"></i>
          <span>Kelola Nilai</span>
        </a>
      </li>

      <li>
        <a href="{{ route('dosen.lihatDaftarMahasiswa') }}"
          class="{{ Request::routeIs('dosen.lihatDaftarMahasiswa') ? 'active' : '' }}">
          <i class="fas fa-users"></i>
          <span>Daftar Mahasiswa</span>
        </a>
      </li>

      <li>
        <a href="{{ route('dosen.absen.index') }}"
          class="{{ Request::routeIs('dosen.absen.index') ? 'active' : '' }}">
          <i class="fas fa-clipboard-check"></i>
          <span>Presensi</span>
        </a>
      </li>

      <li>
        <a href="{{ route('dosen.change_password_form') }}"
          class="{{ Request::routeIs('dosen.change_password_form') ? 'active' : '' }}">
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
