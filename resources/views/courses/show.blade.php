@extends('layouts.app')

@section('title', $course->name . ' | Detail Kursus')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('courses.index') }}" class="text-decoration-none">Course</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $course->name }}</li>
        </ol>
    </nav>

    {{-- Hero Card: Icon, Info Utama & Cover --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if ($course->icon_url)
                            <img src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}"
                                 class="rounded-3 border bg-white p-1"
                                 width="56" height="56" style="object-fit: contain;">
                        @else
                            <div class="rounded-3 border bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold"
                                 style="width: 56px; height: 56px;">
                                {{ strtoupper(substr($course->code, 0, 3)) }}
                            </div>
                        @endif

                        <div>
                            <span class="badge text-bg-{{ $course->status === 'open' ? 'success' : ($course->status === 'closed' ? 'secondary' : 'warning') }}">
                                {{ ucfirst($course->status) }}
                            </span>
                            <div class="small text-muted mt-1">{{ $course->code }}</div>
                        </div>
                    </div>

                    <h1 class="h2 fw-bold mb-2">{{ $course->name }}</h1>
                    <p class="text-muted mb-4">
                        {{ $course->description ?: 'Belum ada deskripsi singkat untuk kursus ini.' }}
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                            Kembali ke Katalog
                        </a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">
                            Edit Course
                        </a>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                  onsubmit="return confirm('Hapus kursus ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="col-lg-5">
                    @if ($course->cover_url)
                        <img src="{{ $course->cover_url }}" alt="Cover {{ $course->name }}"
                             class="img-fluid rounded-3 border shadow-sm w-100"
                             style="max-height: 260px; object-fit: cover;">
                    @else
                        <div class="rounded-3 border bg-light d-flex flex-column align-items-center justify-content-center text-muted p-4"
                             style="height: 220px;">
                            <div class="fw-semibold">{{ $course->code }}</div>
                            <div class="small">Cover kursus belum diunggah</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Bawah: Ringkasan + Video Materi & Detail Course --}}
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase small text-success fw-semibold mb-1">Ringkasan Course</div>
                    <h2 class="h4 fw-bold mb-3">Informasi Pembelajaran</h2>
                    <p class="text-secondary mb-4">
                        {{ $course->description ?: 'Belum ada deskripsi materi pembelajaran yang ditambahkan.' }}
                    </p>

                    <div class="border-top pt-3">
                        <h3 class="h6 fw-bold mb-2">Video Singkat Materi Kursus</h3>
                        @if ($course->video_url)
                            <video controls class="rounded-3 border w-100" style="max-height: 360px; background: #000;">
                                <source src="{{ $course->video_url }}">
                                Browser Anda tidak mendukung pemutar video HTML5.
                            </video>
                        @else
                            <div class="alert alert-light border text-muted mb-0">
                                Belum ada video singkat materi yang diunggah. Anda dapat mengunggahnya melalui halaman
                                <a href="{{ route('courses.edit', $course) }}" class="alert-link">Edit Course</a>.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Informasi Course</div>
                    <h2 class="h5 fw-bold mb-3">Detail Course</h2>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">BIAYA</span>
                            <span class="fw-semibold">Rp {{ number_format($course->fee, 0, ',', '.') }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">KUOTA</span>
                            <span class="fw-semibold">{{ $course->quota }} peserta</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">MULAI</span>
                            <span class="fw-semibold">{{ $course->start_date?->format('d M Y') ?? '-' }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">ENROLLMENT</span>
                            <span class="fw-semibold">{{ $course->enrollments_count }} peserta</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">SISA KURSI</span>
                            <span class="fw-semibold">{{ max(0, $course->quota - $course->enrollments_count) }} kursi</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
