@extends('layouts.app')

@section('title', 'Data Participant')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Data Participant</h1>
            <p class="text-muted mb-0">Admin dan Operator dapat menambah dan mengedit. Hapus hanya untuk Admin.</p>
        </div>
        <a href="{{ route('participants.create') }}" class="btn btn-primary">+ Tambah Participant</a>
    </div>

    <form method="GET" action="{{ route('participants.index') }}" class="row g-2 mb-3">
        <div class="col-md-8">
            <input type="search" name="q" value="{{ $search }}" class="form-control"
                   placeholder="Cari nama atau email participant">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Enrollment</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($participants as $participant)
                        <tr>
                            <td>
                                <img src="{{ $participant->photo_url }}" alt="Foto {{ $participant->name }}"
                                     class="rounded-circle border" width="44" height="44"
                                     style="object-fit: cover">
                            </td>
                            <td>{{ $participant->name }}</td>
                            <td>{{ $participant->email }}</td>
                            <td>{{ $participant->phone ?: '-' }}</td>
                            <td>{{ $participant->enrollments_count }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('participants.edit', $participant) }}"
                                       class="btn btn-sm btn-outline-warning">Edit</a>

                                    @can('delete-records')
                                        <form method="POST"
                                              action="{{ route('participants.destroy', $participant) }}"
                                              onsubmit="return confirm('Hapus participant beserta enrollment-nya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada participant.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $participants->links() }}</div>
</div>
@endsection
