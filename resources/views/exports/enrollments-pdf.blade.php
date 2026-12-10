@extends('exports._layout')

@section('title', 'Laporan Enrollment KursusKu')
@section('heading', 'Laporan Data Enrollment KursusKu')
@section('meta_extra')
    &bull; Total Data: {{ $enrollments->count() }}
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Participant</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Kode</th>
                <th>Kursus</th>
                <th class="text-right">Biaya</th>
                <th>Tgl Mulai</th>
                <th>Status</th>
                <th>Tgl Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enrollments as $index => $enrollment)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $enrollment->participant?->name ?? '-' }}</td>
                    <td>{{ $enrollment->participant?->email ?? '-' }}</td>
                    <td>{{ $enrollment->participant?->phone ?? '-' }}</td>
                    <td>{{ $enrollment->course?->code ?? '-' }}</td>
                    <td>{{ $enrollment->course?->name ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($enrollment->course?->fee ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $enrollment->course?->start_date?->format('d/m/Y') ?? '-' }}</td>
                    <td><span class="badge">{{ ucfirst($enrollment->status) }}</span></td>
                    <td>{{ $enrollment->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data enrollment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        Total Estimasi Biaya Terdaftar: Rp {{ number_format($totalFee, 0, ',', '.') }}
    </div>
@endsection
