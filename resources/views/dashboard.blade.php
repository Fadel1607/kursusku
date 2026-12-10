@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Advanced Analytics Dashboard</h1>
            <p class="text-muted mb-0">
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>
                <span class="badge text-bg-{{ auth()->user()->role === 'admin' ? 'danger' : 'primary' }} ms-1">
                    {{ ucfirst(auth()->user()->role ?? 'user') }}
                </span>
                &mdash; Ringkasan operasional dan analitik KursusKu berdasarkan data database.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('dashboard') }}" class="d-flex align-items-center gap-2">
                <label for="months" class="small text-muted text-nowrap mb-0">Periode Grafik:</label>
                <select name="months" id="months" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="3" @selected($months === 3)>3 Bulan</option>
                    <option value="6" @selected($months === 6)>6 Bulan</option>
                    <option value="12" @selected($months === 12)>12 Bulan</option>
                </select>
            </form>
            <a href="{{ route('enrollments.export.csv') }}" class="btn btn-sm btn-outline-success">
                Export CSV
            </a>
            <a href="{{ route('enrollments.export.pdf') }}" class="btn btn-sm btn-outline-danger">
                Export PDF
            </a>
        </div>
    </div>

    {{-- KPI Utama --}}
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100 border-0 border-start border-primary border-4">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Total Course</div>
                    <div class="display-6 fw-bold my-1">{{ $stats['courses'] }}</div>
                    <div class="small text-muted">
                        <span class="text-success fw-semibold">{{ $stats['open_courses'] }} Open</span> &bull;
                        {{ $stats['closed_courses'] }} Closed &bull;
                        {{ $stats['draft_courses'] }} Draft
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100 border-0 border-start border-info border-4">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Total Participant</div>
                    <div class="display-6 fw-bold my-1">{{ $stats['participants'] }}</div>
                    <div class="small text-muted">
                        <span class="text-info fw-semibold">+{{ $stats['participants_this_month'] }}</span> peserta baru bulan ini
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100 border-0 border-start border-success border-4">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Total Enrollment</div>
                    <div class="display-6 fw-bold my-1">{{ $stats['enrollments'] }}</div>
                    <div class="small text-muted">
                        <span class="text-success fw-semibold">+{{ $stats['enrollments_this_month'] }}</span> enrollment bulan ini
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100 border-0 border-start border-warning border-4">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Estimasi Pendapatan</div>
                    <div class="h3 fw-bold my-2 text-dark">
                        Rp {{ number_format($stats['estimated_revenue'], 0, ',', '.') }}
                    </div>
                    <div class="small text-muted">
                        Dari total {{ number_format($stats['total_quota'], 0, ',', '.') }} kapasitas kuota
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Analitik Tambahan --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Enrollment Bulan Ini</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['enrollments_this_month'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Course Paling Diminati</div>
                    <div class="h5 fw-bold mb-0 text-truncate" title="{{ $stats['top_course_name'] }}">
                        {{ $stats['top_course_name'] }}
                    </div>
                    <div class="small text-muted">{{ $stats['top_course_enrollments'] }} pendaftar</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Rata-rata Enrollment / Course</div>
                    <div class="h4 fw-bold mb-0">{{ number_format($stats['avg_enrollment_per_course'], 1, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pemakaian Total Kuota</div>
                    <div class="h4 fw-bold mb-0">{{ number_format($stats['occupancy_rate'], 1, ',', '.') }}%</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row Grafik Utama: Grafik 1 (Enrollment per Course) & Grafik 2 (Trend Enrollment) --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h6 mb-0 fw-bold">Enrollment per Course</h2>
                        <small class="text-muted">Membandingkan jumlah enrollment pada setiap course.</small>
                    </div>
                    <span class="badge text-bg-light border">Horizontal Bar</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 280px;">
                        <canvas id="enrollmentPerCourseChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h6 mb-0 fw-bold">Trend Enrollment {{ $months }} Bulan</h2>
                        <small class="text-muted">Perkembangan jumlah pendaftaran berdasarkan waktu.</small>
                    </div>
                    <span class="badge text-bg-light border">Line Chart</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 280px;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row Grafik Tambahan: Okupansi Kuota + Status Kursus + Pendapatan --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Okupansi Kursus (Terisi vs Sisa)</h2>
                    <span class="badge text-bg-light border">Stacked Bar</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 260px;">
                        <canvas id="occupancyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Status Kursus</h2>
                    <span class="badge text-bg-light border">Doughnut</span>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="position: relative; height: 240px; width: 100%;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Estimasi Pendapatan per Kursus</h2>
                    <span class="badge text-bg-light border">Bar Chart</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 260px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row Bawah: Top Kursus + Course Hampir Penuh & Audit Log --}}
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Top Kursus Berdasarkan Pendaftar</h2>
                    <a href="{{ route('courses.index') }}" class="small text-decoration-none">Kelola Kursus &rarr;</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kursus</th>
                                    <th>Terdaftar</th>
                                    <th style="width: 150px;">Okupansi</th>
                                    <th class="text-end">Estimasi Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topCourses as $course)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $course->name }}</div>
                                            <div class="small text-muted">{{ $course->code }} &bull; {{ ucfirst($course->status) }}</div>
                                        </td>
                                        <td>{{ $course->enrollments_count }} / {{ $course->quota }}</td>
                                        <td>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $course->occupancy_percent >= 80 ? 'danger' : ($course->occupancy_percent >= 50 ? 'warning' : 'success') }}"
                                                     role="progressbar"
                                                     style="width: {{ $course->occupancy_percent }}%">
                                                </div>
                                            </div>
                                            <div class="small text-muted mt-1">{{ $course->occupancy_percent }}%</div>
                                        </td>
                                        <td class="text-end text-nowrap fw-semibold">
                                            Rp {{ number_format($course->estimated_revenue, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada data kursus.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h2 class="h6 mb-0 fw-bold">Course Hampir Penuh</h2>
                    <small class="text-muted">Course berstatus open dengan keterisian minimal 80%.</small>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($nearlyFullCourses as $course)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $course->name }}</div>
                                <small class="text-muted">{{ $course->code }} &bull; {{ $course->enrollments_count }}/{{ $course->quota }} peserta</small>
                            </div>
                            <span class="badge text-bg-danger">{{ $course->occupancy_percent }}%</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small py-3 text-center">
                            Belum ada course open dengan keterisian &ge; 80%.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-lg-5">
            @if(auth()->user()->isAdmin())
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0 fw-bold">Aktivitas Admin Terbaru</h2>
                        <a href="{{ route('audit-logs.index') }}" class="small text-decoration-none">Lihat Semua &rarr;</a>
                    </div>
                    <ul class="list-group list-group-flush">
                        @forelse ($recentLogs as $log)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <span class="badge {{ $log->action_badge_class }} me-1">
                                            {{ strtoupper($log->action) }}
                                        </span>
                                        <span class="small fw-semibold">{{ $log->user?->name ?? 'Publik' }}</span>
                                        <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($log->description, 85) }}</div>
                                    </div>
                                    <small class="text-muted text-nowrap">
                                        {{ $log->created_at?->diffForHumans() }}
                                    </small>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-3">
                                Belum ada aktivitas tercatat.
                            </li>
                        @endforelse
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0 fw-bold">Profil Akun Saya</h2>
                    <a href="{{ route('profile.edit') }}" class="small text-decoration-none">Edit Profil &rarr;</a>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4">Nama</dt>
                        <dd class="col-sm-8">{{ auth()->user()->name }}</dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ auth()->user()->email }}</dd>

                        <dt class="col-sm-4">Role</dt>
                        <dd class="col-sm-8">
                            <span class="badge text-bg-{{ auth()->user()->role === 'admin' ? 'danger' : 'primary' }}">
                                {{ ucfirst(auth()->user()->role ?? 'user') }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Terdaftar sejak</dt>
                        <dd class="col-sm-8 mb-0">{{ auth()->user()->created_at?->format('d/m/Y') ?? '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.Chart === 'undefined') {
        console.warn('Chart.js belum dimuat.');
        return;
    }

    const chartData = @json($charts);

    // Grafik 1: Enrollment per Course (Horizontal Bar)
    const enrollmentPerCourseEl = document.getElementById('enrollmentPerCourseChart');
    if (enrollmentPerCourseEl) {
        new window.Chart(enrollmentPerCourseEl, {
            type: 'bar',
            data: {
                labels: chartData.enrollmentPerCourse.labels,
                datasets: [{
                    label: 'Jumlah Enrollment',
                    data: chartData.enrollmentPerCourse.data,
                    backgroundColor: '#0d6efd',
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    // Grafik 2: Trend Enrollment Bulanan (Line Chart)
    const trendEl = document.getElementById('trendChart');
    if (trendEl) {
        new window.Chart(trendEl, {
            type: 'line',
            data: {
                labels: chartData.monthlyTrend.labels,
                datasets: [{
                    label: 'Jumlah Pendaftaran',
                    data: chartData.monthlyTrend.data,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#198754'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    // 3. Okupansi Kursus (Stacked Bar Chart)
    const occupancyEl = document.getElementById('occupancyChart');
    if (occupancyEl) {
        new window.Chart(occupancyEl, {
            type: 'bar',
            data: {
                labels: chartData.courseOccupancy.labels,
                datasets: [
                    {
                        label: 'Terdaftar',
                        data: chartData.courseOccupancy.enrolled,
                        backgroundColor: '#0d6efd'
                    },
                    {
                        label: 'Sisa Kuota',
                        data: chartData.courseOccupancy.remaining,
                        backgroundColor: '#dee2e6'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    // 4. Distribusi Status Kursus (Doughnut Chart)
    const statusEl = document.getElementById('statusChart');
    if (statusEl) {
        new window.Chart(statusEl, {
            type: 'doughnut',
            data: {
                labels: chartData.courseStatus.labels,
                datasets: [{
                    data: chartData.courseStatus.data,
                    backgroundColor: ['#198754', '#dc3545', '#6c757d'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // 5. Estimasi Pendapatan per Kursus (Bar Chart)
    const revenueEl = document.getElementById('revenueChart');
    if (revenueEl) {
        new window.Chart(revenueEl, {
            type: 'bar',
            data: {
                labels: chartData.revenueByCourse.labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: chartData.revenueByCourse.data,
                    backgroundColor: '#ffc107',
                    borderColor: '#e0a800',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
