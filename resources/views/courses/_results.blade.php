<div id="course-results">
    <p class="text-muted small mb-2">
        Total hasil: {{ $courses->total() }} kursus
        (halaman {{ $courses->currentPage() }} dari {{ $courses->lastPage() }})
    </p>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Biaya</th>
                            <th>Kuota</th>
                            <th>Tanggal Mulai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($course->icon_url)
                                        <img src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}"
                                             class="rounded border bg-white p-1 flex-shrink-0"
                                             width="40" height="40" style="object-fit: contain;">
                                    @else
                                        <div class="rounded border bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold small flex-shrink-0"
                                             style="width: 40px; height: 40px;">
                                            {{ strtoupper(substr($course->code, 0, 3)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $course->name }}</div>
                                        <div class="small text-muted">{{ $course->code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge text-bg-{{ $course->status === 'open' ? 'success' : ($course->status === 'closed' ? 'secondary' : 'warning') }}">
                                    {{ $course->status }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                            <td>{{ $course->quota }}</td>
                            <td>{{ $course->start_date->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="btn btn-sm btn-outline-primary">Detail</a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="btn btn-sm btn-outline-warning">Edit</a>

                                    {{-- Tombol Hapus hanya muncul untuk Admin --}}
                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        <form method="POST"
                                              action="{{ route('courses.destroy', $course) }}"
                                              onsubmit="return confirm('Hapus kursus ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada kursus yang sesuai pencarian/filter.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $courses->links() }}
    </div>
</div>
