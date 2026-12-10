@extends('layouts.app')

@section('title', 'Edit Kursus')

@section('content')
<div class="container py-4" style="max-width: 820px">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <small class="text-uppercase text-muted fw-semibold">Update Course</small>
            <h1 class="h3 mb-0">Edit {{ $course->name }}</h1>
        </div>
        <a href="{{ route('courses.show', $course) }}"
           class="btn btn-outline-secondary">Batal</a>
    </div>

    {{-- novalidate: matikan validasi browser supaya yang bekerja validasi server (Laravel) --}}
    <form method="POST" action="{{ route('courses.update', $course) }}"
          enctype="multipart/form-data" class="card shadow-sm" novalidate>
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="code" class="form-label">Kode Kursus</label>
                    <input type="text" id="code" name="code"
                           value="{{ old('code', $course->code) }}"
                           class="form-control @error('code') is-invalid @enderror">
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8 mb-3">
                    <label for="name" class="form-label">Nama Kursus</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $course->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $course->description) }}</textarea>
                <div class="form-text">Deskripsi ini ditampilkan pada halaman detail dan ringkasan pembelajaran kursus.</div>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Cover & Icon Course --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="border rounded p-3 h-100 bg-light-subtle">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            @if ($course->cover_url)
                                <img src="{{ $course->cover_url }}" alt="Cover {{ $course->name }}"
                                     class="rounded border" width="96" height="60" style="object-fit: cover;">
                            @else
                                <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted small fw-semibold"
                                     style="width: 96px; height: 60px;">
                                    No Cover
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold small">Cover Course</div>
                                <div class="text-muted small">Rasio lebar untuk halaman detail.</div>
                            </div>
                        </div>

                        <label for="cover" class="form-label small mb-1">Upload cover baru</label>
                        <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp"
                               class="form-control form-control-sm @error('cover') is-invalid @enderror">
                        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 5 MB.</div>
                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($course->cover_url)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="remove_cover" name="remove_cover">
                                <label class="form-check-label small text-danger" for="remove_cover">
                                    Hapus cover saat ini
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100 bg-light-subtle">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            @if ($course->icon_url)
                                <img src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}"
                                     class="rounded border bg-white p-1" width="60" height="60" style="object-fit: contain;">
                            @else
                                <div class="rounded border bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold"
                                     style="width: 60px; height: 60px;">
                                    {{ strtoupper(substr($course->code, 0, 3)) }}
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold small">Icon Course</div>
                                <div class="text-muted small">Visual kecil untuk tabel daftar & detail.</div>
                            </div>
                        </div>

                        <label for="icon" class="form-label small mb-1">Upload icon baru</label>
                        <input type="file" id="icon" name="icon" accept="image/jpeg,image/png,image/webp,image/svg+xml"
                               class="form-control form-control-sm @error('icon') is-invalid @enderror">
                        <div class="form-text">JPG, PNG, WEBP, atau SVG. Maksimal 1 MB.</div>
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($course->icon_url)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="remove_icon" name="remove_icon">
                                <label class="form-check-label small text-danger" for="remove_icon">
                                    Hapus icon saat ini
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Video Singkat Materi --}}
            <div class="border rounded p-3 mb-3 bg-light-subtle">
                <div class="fw-semibold small mb-1">Video Singkat Materi Kursus</div>
                @if ($course->video_url)
                    <div class="mb-2">
                        <video controls class="rounded border w-100" style="max-height: 240px; background: #000;">
                            <source src="{{ $course->video_url }}">
                            Browser Anda tidak mendukung pemutar video HTML5.
                        </video>
                    </div>
                @else
                    <div class="text-muted small mb-2">Belum ada video singkat materi yang diunggah.</div>
                @endif

                <label for="video" class="form-label small mb-1">Upload video baru (opsional)</label>
                <input type="file" id="video" name="video" accept="video/mp4,video/webm,video/ogg,video/quicktime"
                       class="form-control form-control-sm @error('video') is-invalid @enderror">
                <div class="form-text">Format MP4, WEBM, OGG, atau MOV. Maksimal 50 MB.</div>
                @error('video')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($course->video_url)
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" value="1" id="remove_video" name="remove_video">
                        <label class="form-check-label small text-danger" for="remove_video">
                            Hapus video saat ini
                        </label>
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fee" class="form-label">Biaya</label>
                    <input type="number" id="fee" name="fee" min="0"
                           value="{{ old('fee', $course->fee) }}"
                           class="form-control @error('fee') is-invalid @enderror">
                    @error('fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="quota" class="form-label">Kuota</label>
                    <input type="number" id="quota" name="quota" min="1" max="500"
                           value="{{ old('quota', $course->quota) }}"
                           class="form-control @error('quota') is-invalid @enderror">
                    @error('quota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date"
                           value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}"
                           class="form-control @error('start_date') is-invalid @enderror">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('status', $course->status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('courses.show', $course) }}"
               class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
