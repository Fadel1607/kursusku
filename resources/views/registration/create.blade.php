@extends('layouts.app')

@section('title', 'Pendaftaran Course')

@section('content')
<div class="container py-4" style="max-width: 680px">
    <h1 class="h3 mb-1">Pendaftaran Course</h1>
    <p class="text-muted">Isi data berikut untuk mendaftar. Tidak perlu login.</p>

    {{-- novalidate: validasi dilakukan di server (Laravel), bukan hanya atribut HTML --}}
    <form method="POST" action="{{ route('registration.store') }}"
          enctype="multipart/form-data" class="card card-body" novalidate>
        @csrf

        <div class="mb-3">
            <label for="course_id" class="form-label">Course</label>
            <select id="course_id" name="course_id"
                    class="form-select @error('course_id') is-invalid @enderror">
                <option value="">-- Pilih Course --</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                        {{ $course->code }} - {{ $course->name }}
                        @if ($course->status === 'closed') (pendaftaran ditutup) @endif
                    </option>
                @endforeach
            </select>
            @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">No. HP</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                   class="form-control @error('phone') is-invalid @enderror">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Foto (opsional, JPG/JPEG/PNG/WEBP, maks 2 MB)</label>
            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
                   class="form-control @error('photo') is-invalid @enderror">
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>
</div>
@endsection
