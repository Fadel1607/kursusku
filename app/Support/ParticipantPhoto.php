<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Simpan/hapus foto participant di public/uploads/participants
 * (tanpa symlink, aman dijalankan di Laragon Windows).
 */
class ParticipantPhoto
{
    public static function store(UploadedFile $file): string
    {
        $name = Str::uuid()->toString() . '.' . $file->extension();
        $file->move(public_path('uploads/participants'), $name);

        return $name;
    }

    public static function delete(?string $name): void
    {
        if ($name) {
            File::delete(public_path('uploads/participants/' . $name));
        }
    }
}
