@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" value="{{ old('name', $participant?->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $participant?->email) }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">No. HP</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $participant?->phone) }}"
           class="form-control @error('phone') is-invalid @enderror">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="photo" class="form-label">Foto Participant (JPG/JPEG/PNG/WEBP, maks 2 MB)</label>

    @if ($participant)
        <div class="mb-2">
            <img src="{{ $participant->photo_url }}" alt="Foto saat ini"
                 class="rounded border" width="96" height="96" style="object-fit: cover">
            <div class="form-text">
                {{ $participant->photo ? 'Foto saat ini. Pilih file baru untuk mengganti.' : 'Belum ada foto (memakai default avatar).' }}
            </div>
        </div>
    @endif

    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
           class="form-control @error('photo') is-invalid @enderror">
    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
