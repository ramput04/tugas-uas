<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    public static function diskName(): string
    {
        return (string) config('filesystems.default', 'local');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $path = $file->storePublicly($directory, self::diskName());

        if (! is_string($path) || $path === '') {
            throw new \RuntimeException('Gagal mengunggah berkas ke storage.');
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk(self::diskName())->delete($path);
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return Storage::disk(self::diskName())->url($path);
    }
}
