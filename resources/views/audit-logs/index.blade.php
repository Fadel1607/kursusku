@extends('layouts.app')

@section('title', 'Audit Log Aktivitas Admin')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Audit Log Aktivitas Admin</h1>
            <p class="text-muted mb-0">Rekam jejak aktivitas login, perubahan data, penghapusan, dan export laporan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('audit-logs.export.csv', request()->query()) }}"
               class="btn btn-outline-success">
                Export CSV
            </a>
            <a href="{{ route('audit-logs.export.pdf', request()->query()) }}"
               class="btn btn-outline-danger">
                Export PDF
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Log</div>
                    <div class="h4 fw-bold mb-0">{{ $summary['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Aktivitas Hari Ini</div>
                    <div class="h4 fw-bold text-primary mb-0">{{ $summary['today'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Export</div>
                    <div class="h4 fw-bold text-success mb-0">{{ $summary['exports'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Aksi Hapus</div>
                    <div class="h4 fw-bold text-danger mb-0">{{ $summary['deletes'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('audit-logs.index') }}" class="card card-body shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label for="q" class="form-label small text-muted mb-1">Kata Kunci</label>
                <input type="search" id="q" name="q" value="{{ $filters['q'] }}"
                       class="form-control" placeholder="Deskripsi, user, IP...">
            </div>

            <div class="col-md-2">
                <label for="action" class="form-label small text-muted mb-1">Action</label>
                <select name="action" id="action" class="form-select">
                    <option value="">Semua Action</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}" @selected($filters['action'] === $action)>
                            {{ strtoupper($action) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="entity_type" class="form-label small text-muted mb-1">Module</label>
                <select name="entity_type" id="entity_type" class="form-select">
                    <option value="">Semua Module</option>
                    @foreach ($modules as $module)
                        <option value="{{ $module }}" @selected($filters['entity_type'] === $module)>
                            {{ $module }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="user_id" class="form-label small text-muted mb-1">User</label>
                <select name="user_id" id="user_id" class="form-select">
                    <option value="">Semua User</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) $filters['user_id'] === (string) $user->id)>
                            {{ $user->name }} ({{ $user->role }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <div class="row g-2">
                    <div class="col-6">
                        <label for="from" class="form-label small text-muted mb-1">Dari Tanggal</label>
                        <input type="date" id="from" name="from" value="{{ $filters['from'] }}" class="form-control">
                    </div>
                    <div class="col-6">
                        <label for="to" class="form-label small text-muted mb-1">Sampai</label>
                        <input type="date" id="to" name="to" value="{{ $filters['to'] }}" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
        @if(array_filter($filters))
            <div class="mt-2">
                <a href="{{ route('audit-logs.index') }}" class="small text-decoration-none">Reset filter</a>
            </div>
        @endif
    </form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module / Record ID</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-nowrap small">
                                {{ $log->created_at?->format('d/m/Y H:i:s') }}
                            </td>
                            <td>
                                @if($log->user)
                                    <div class="fw-semibold">{{ $log->user->name }}</div>
                                    <div class="small text-muted">{{ ucfirst($log->user->role) }}</div>
                                @else
                                    <span class="text-muted">System / Publik</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $log->action_badge_class }}">
                                    {{ strtoupper($log->action) }}
                                </span>
                            </td>
                            <td class="small text-nowrap">
                                @if($log->entity_type)
                                    <code>{{ $log->entity_type }}@if($log->entity_id)#{{ $log->entity_id }}@endif</code>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $log->description }}</td>
                            <td class="small text-muted text-nowrap">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada catatan aktivitas yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $logs->links() }}
    </div>
</div>
@endsection
