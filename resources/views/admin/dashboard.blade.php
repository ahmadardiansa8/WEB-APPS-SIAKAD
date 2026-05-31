@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold text-danger">
            Selamat Datang, {{ Auth::user()->name }}
        </h3>
        <p class="text-muted">
            Dashboard Sistem Informasi Akademik Universitas 17 Agustus 1945
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row g-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card red">
                <div>
                    <h6>Total Pengguna</h6>
                    <h2>{{ $totalUsers ?? 0 }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card yellow">
                <div>
                    <h6>Total Dosen</h6>
                    <h2>{{ $totalDosen ?? 0 }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card red">
                <div>
                    <h6>Total Mahasiswa</h6>
                    <h2>{{ $totalMahasiswa ?? 0 }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card yellow">
                <div>
                    <h6>Mata Kuliah</h6>
                    <h2>{{ $totalMataKuliah ?? 0 }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK --}}
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white fw-semibold">
                    <i class="fas fa-chart-bar me-2"></i>Grafik Data Akademik
                </div>
                <div class="card-body">
                    <canvas id="dashboardChart" height="90"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Konten --}}
    <div class="row g-4 mt-3">

        {{-- Pengumuman --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white fw-semibold">
                    <i class="fas fa-bullhorn me-2"></i>Pengumuman
                </div>
                <div class="card-body">
                    <form id="announcement-form" action="{{ route('admin.announcements.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul</label>
                            <input type="text" name="title" id="announcement_title" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Isi</label>
                            <textarea name="content" id="announcement_content" class="form-control" rows="4"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ditujukan Untuk</label>
                            <select name="target_role" class="form-select">
                                <option value="Semua">Semua</option>
                                <option value="Dosen">Dosen</option>
                                <option value="Mahasiswa">Mahasiswa</option>
                            </select>
                        </div>

                        <button class="btn btn-warning w-100 fw-semibold" id="submit-announcement">
                            <i class="fas fa-paper-plane me-2"></i>Posting Pengumuman
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning fw-semibold">
                    <i class="fas fa-layer-group me-2"></i>Ringkasan Data
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tbody>
                        @foreach ($dataSummary as $jenis => $data)
                            <tr>
                                <td class="fw-semibold">{{ $jenis }}</td>
                                <td class="text-center">
                                    <span class="badge bg-danger rounded-pill">
                                        {{ $data['count'] ?? 0 }}
                                    </span>
                                </td>
                                <td class="text-end text-muted small">
                                    {{ $data['last_updated']
                                        ? \Carbon\Carbon::parse($data['last_updated'])->diffForHumans()
                                        : '-' }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
/* CARD TOTAL BULAT (AMAN) */
.stat-card {
    padding: 1.4rem 1.8rem;
    border-radius: 50px; /* bikin pill */
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 25px rgba(0,0,0,.12);
    transition: .3s;
}

.stat-card h6 {
    margin-bottom: 4px;
    opacity: .9;
}

.stat-card h2 {
    font-weight: 800;
    margin: 0;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(255,255,255,.25);
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    font-size: 1.8rem;
    opacity: .9;
}

.stat-card.red {
    background: linear-gradient(135deg, #c00000, #ff3b3b);
}

.stat-card.yellow {
    background: linear-gradient(135deg, #ffb703, #ffd166);
    color: #212529;
}

.stat-card:hover {
    transform: translateY(-5px);
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('dashboardChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Pengguna', 'Dosen', 'Mahasiswa', 'Mata Kuliah'],
        datasets: [{
            data: [
                {{ $totalUsers ?? 0 }},
                {{ $totalDosen ?? 0 }},
                {{ $totalMahasiswa ?? 0 }},
                {{ $totalMataKuliah ?? 0 }}
            ],
            backgroundColor: ['#c00000','#ffb703','#ff3b3b','#ffd166']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endpush
