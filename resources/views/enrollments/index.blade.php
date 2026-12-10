@extends('layouts.app')

@section('title', 'Laporan Enrollment')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Laporan Enrollment KursusKu</h1>
            <p class="text-muted mb-0">Data gabungan dari tabel enrollments, participants, dan courses.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('enrollments.export.csv', request()->query()) }}"
               class="btn btn-outline-success">
                Export CSV
            </a>
            <a href="{{ route('enrollments.export.pdf', request()->query()) }}"
               class="btn btn-outline-danger">
                Export PDF
            </a>
            <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                + Tambah Enrollment
            </a>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('enrollments.index') }}" class="card card-body shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="q" class="form-label small text-muted mb-1">Cari Participant / Kursus</label>
                <input type="search" id="q" name="q" value="{{ $filters['q'] }}"
                       class="form-control" placeholder="Nama, email, kode kursus...">
            </div>

            <div class="col-md-3">
                <label for="course_id" class="form-label small text-muted mb-1">Kursus</label>
                <select name="course_id" id="course_id" class="form-select">
                    <option value="">Semua Kursus</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) $filters['course_id'] === (string) $course->id)>
                            {{ $course->code }} - {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="from" class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" id="from" name="from" value="{{ $filters['from'] }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label for="to" class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" id="to" name="to" value="{{ $filters['to'] }}" class="form-control">
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Participant</th>
                            <th>Course</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td>
                                <img src="{{ $enrollment->participant->photo_url }}"
                                     alt="{{ $enrollment->participant->name }}"
                                     class="rounded-circle"
                                     width="40"
                                     height="40"
                                     style="object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $enrollment->participant->name }}</div>
                                <div class="small text-muted">{{ $enrollment->participant->email }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-light border">{{ $enrollment->course->code }}</span>
                                {{ $enrollment->course->name }}
                            </td>
                            <td>{{ $enrollment->course->start_date->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-success">{{ ucfirst($enrollment->status) }}</span></td>
                            <td class="small text-muted">{{ $enrollment->created_at?->format('d/m/Y H:i') }}</td>
                            <td>
                                @if(auth()->check() && auth()->user()->isAdmin())
                                    <form method="POST"
                                          action="{{ route('enrollments.destroy', $enrollment) }}"
                                          onsubmit="return confirm('Hapus data enrollment ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada enrollment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $enrollments->links() }}
    </div>
</div>
@endsection
