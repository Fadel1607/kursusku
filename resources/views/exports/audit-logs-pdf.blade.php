@extends('exports._layout')

@section('title', 'Laporan Audit Log Aktivitas Admin')
@section('heading', 'Audit Log Aktivitas Admin & Staff')
@section('meta_extra')
    &bull; Total Log: {{ $logs->count() }}
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 110px;">Waktu</th>
                <th style="width: 110px;">User</th>
                <th style="width: 75px;">Aksi</th>
                <th style="width: 85px;">Entitas</th>
                <th>Deskripsi Aktivitas</th>
                <th style="width: 90px;">IP Address</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $index => $log)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $log->created_at?->format('d/m/Y H:i:s') ?? '-' }}</td>
                    <td>
                        {{ $log->user?->name ?? 'System / Publik' }}
                        @if($log->user?->role)
                            ({{ $log->user->role }})
                        @endif
                    </td>
                    <td><span class="badge">{{ strtoupper($log->action) }}</span></td>
                    <td>
                        {{ $log->entity_type ?? '-' }}
                        @if($log->entity_id)
                            #{{ $log->entity_id }}
                        @endif
                    </td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->ip_address ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada catatan aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
