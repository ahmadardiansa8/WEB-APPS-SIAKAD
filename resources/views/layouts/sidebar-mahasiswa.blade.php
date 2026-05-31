<style>
/* ================= SIDEBAR MAHASISWA ================= */
.sidebar-mahasiswa {
    width: 260px;
    min-height: 100vh;
    background: linear-gradient(180deg, #B11226, #D61C1C);
    color: #ffffff;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
    z-index: 1000;
}

/* Scrollbar */
.sidebar-mahasiswa::-webkit-scrollbar {
    width: 8px;
}
.sidebar-mahasiswa::-webkit-scrollbar-thumb {
    background: #ffffff;
    border-radius: 10px;
}
.sidebar-mahasiswa {
    scrollbar-width: thin;
    scrollbar-color: #ffffff transparent;
}

/* Header */
.sidebar-mahasiswa .sidebar-header {
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.3);
}
.sidebar-mahasiswa .sidebar-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    color: #FFC107;
}

/* Menu */
.sidebar-mahasiswa .sidebar-nav ul {
    list-style: none;
    padding: 12px;
    margin: 0;
}
.sidebar-mahasiswa .sidebar-nav ul li {
    margin-bottom: 6px;
}
.sidebar-mahasiswa .sidebar-nav ul li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    color: #ffffff;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

/* Icon */
.sidebar-mahasiswa .sidebar-nav ul li a i {
    width: 20px;
    font-size: 16px;
    color: #FFD54F;
}

/* Hover */
.sidebar-mahasiswa .sidebar-nav ul li a:hover {
    background: #FFC107;
    color: #8B0000;
}
.sidebar-mahasiswa .sidebar-nav ul li a:hover i {
    color: #8B0000;
}

/* Active */
.sidebar-mahasiswa .sidebar-nav ul li a.active {
    background: #FFC107;
    color: #8B0000;
    font-weight: 600;
}
.sidebar-mahasiswa .sidebar-nav ul li a.active i {
    color: #8B0000;
}

/* Logout */
.sidebar-mahasiswa .sidebar-nav ul li a[style] {
    background: #ff2e2e !important;
}
.sidebar-mahasiswa .sidebar-nav ul li a[style]:hover {
    background: #c40000 !important;
}
</style>

<div class="sidebar-mahasiswa">
  <div class="sidebar-header">
    <h2><i class="fas fa-user-graduate me-2"></i> Mahasiswa</h2>
  </div>
  <nav class="sidebar-nav">
    <ul>
      <li>
        <a href="{{ route('mahasiswa.dashboard') }}"
          class="{{ Request::routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
          <i class="fas fa-tachometer-alt"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.lihatJadwalKuliah') }}"
          class="{{ Request::routeIs('mahasiswa.lihatJadwalKuliah') ? 'active' : '' }}">
          <i class="fas fa-calendar-day"></i>
          <span>Jadwal Kuliah</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.lihatKHS') }}"
          class="{{ Request::routeIs('mahasiswa.lihatKHS') ? 'active' : '' }}">
          <i class="fas fa-file-alt"></i>
          <span>Kartu Hasil Studi</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.lihatKRS') }}"
          class="{{ Request::routeIs('mahasiswa.lihatKRS') ? 'active' : '' }}">
          <i class="fas fa-clipboard-check"></i>
          <span>KRS</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.lihatRangkumanNilai') }}"
          class="{{ Request::routeIs('mahasiswa.lihatRangkumanNilai') ? 'active' : '' }}">
          <i class="fas fa-chart-line"></i>
          <span>Rangkuman Nilai</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.presensi.form') }}"
          class="{{ Request::routeIs('mahasiswa.presensi.form') ? 'active' : '' }}">
          <i class="bi bi-person-bounding-box"></i>
          <span>Presensi</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.lihatDetailPribadi') }}"
          class="{{ Request::routeIs('mahasiswa.lihatDetailPribadi') ? 'active' : '' }}">
          <i class="bi bi-person-vcard-fill"></i>
          <span>Detail Pribadi</span>
        </a>
      </li>
      {{--- New Settings/Change Password Menu Item for Mahasiswa ---}}
      <li>
        <a href="{{ route('mahasiswa.change_password_form') }}" {{-- Anda perlu membuat route ini --}}
          class="{{ Request::routeIs('mahasiswa.change_password_form') ? 'active' : '' }}">
          <i class="fas fa-cog"></i> {{-- Ikon roda gigi untuk Settings --}}
          <span>Ubah Password</span>
        </a>
      </li>
      {{---------------------------------------------------}}
      <li>
        <a href="{{ route('logout') }}" style="background: var(--bs-danger)"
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