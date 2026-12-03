@extends('layouts.app')

@section('title', 'Laporan Enrollment')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Laporan Enrollment KursusKu</h1>
            <p class="text-muted mb-0">Data gabungan dari tabel enrollments, participants, dan courses.</p>
        </div>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
            + Tambah Enrollment
        </a>
    </div>

    {{-- Pesan sukses sudah ditampilkan oleh layouts/app.blade.php --}}

    <div class="card">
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
                            <td>{{ $enrollment->participant->name }}</td>
                            <td>{{ $enrollment->course->name }}</td>
                            <td>{{ $enrollment->course->start_date->format('d/m/Y') }}</td>
                            <td>{{ $enrollment->status }}</td>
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
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada enrollment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection