@extends('exports._layout')

@section('title', 'Laporan Daftar Kursus')
@section('heading', 'Laporan Daftar Kursus KursusKu')
@section('meta_extra')
    &bull; Total Kursus: {{ $courses->count() }}
    @if($status !== '')
        &bull; Filter Status: {{ ucfirst($status) }}
    @endif
@endsection

@section('content')
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Kode</th>
                <th>Nama Kursus</th>
                <th class="text-right">Biaya</th>
                <th class="text-center">Kuota</th>
                <th class="text-center">Terdaftar</th>
                <th class="text-center">Sisa</th>
                <th>Mulai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $index => $course)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td class="text-right">Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $course->quota }}</td>
                    <td class="text-center">{{ $course->enrollments_count }}</td>
                    <td class="text-center">{{ max(0, $course->quota - $course->enrollments_count) }}</td>
                    <td>{{ $course->start_date?->format('d/m/Y') ?? '-' }}</td>
                    <td><span class="badge">{{ ucfirst($course->status) }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data kursus.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
