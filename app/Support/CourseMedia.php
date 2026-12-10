<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CourseMedia
{
    /**
     * Shared validation rules for course cover, icon, and short video uploads.
     *
     * @return array<string, array<int, string>>
     */
    public static function validationRules(): array
    {
        return [
            'cover'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'icon'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:1024'],
            'video'        => ['nullable', 'file', 'mimes:mp4,webm,ogg,mov', 'max:51200'],
            'remove_cover' => ['nullable', 'boolean'],
            'remove_icon'  => ['nullable', 'boolean'],
            'remove_video' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function validationMessages(): array
    {
        return [
            'cover.image' => 'Cover harus berupa gambar JPG, JPEG, PNG, atau WEBP.',
            'cover.mimes' => 'Format cover harus JPG, JPEG, PNG, atau WEBP.',
            'cover.max'   => 'Ukuran cover maksimal 5 MB.',
            'icon.mimes'  => 'Format icon harus JPG, JPEG, PNG, WEBP, atau SVG.',
            'icon.max'    => 'Ukuran icon maksimal 1 MB.',
            'video.mimes' => 'Format video harus MP4, WEBM, OGG, atau MOV.',
            'video.max'   => 'Ukuran video maksimal 50 MB.',
        ];
    }

    public static function storeCover(UploadedFile $file): string
    {
        return $file->store('courses/covers', 'public');
    }

    public static function storeIcon(UploadedFile $file): string
    {
        return $file->store('courses/icons', 'public');
    }

    public static function storeVideo(UploadedFile $file): string
    {
        return $file->store('courses/videos', 'public');
    }

    public static function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
