@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')
<div class="container py-4" style="max-width: 720px">
    <div class="mb-4">
        <h1 class="h3 mb-1">Pendaftaran Kursus</h1>
        <p class="text-muted mb-0">Isi formulir di bawah untuk mendaftar sebagai peserta.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('registration.store') }}"
          enctype="multipart/form-data"
          class="card card-body shadow-sm" novalidate>
        @csrf

        {{-- Pilih Course --}}
        <div class="mb-3">
            <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
            <select name="course_id" id="course_id"
                    class="form-select @error('course_id') is-invalid @enderror">
                <option value="">-- Pilih Course --</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}"
                        @selected(old('course_id') == $course->id)>
                        {{ $course->code }} - {{ $course->name }}
                        (Kuota: {{ $course->quota }})
                    </option>
                @endforeach
            </select>
            @error('course_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nama --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name"
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Masukkan nama lengkap">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="contoh@email.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- No. HP --}}
        <div class="mb-3">
            <label for="phone" class="form-label">No. HP</label>
            <input type="text" name="phone" id="phone"
                   value="{{ old('phone') }}"
                   class="form-control @error('phone') is-invalid @enderror"
                   placeholder="08xxxxxxxxxx">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Foto --}}
        <div class="mb-3">
            <label for="photo" class="form-label">Foto Participant</label>
            <input type="file" name="photo" id="photo"
                   class="form-control @error('photo') is-invalid @enderror"
                   accept=".jpg,.jpeg,.png,.webp">
            <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</div>
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                Daftar Sekarang
            </button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection