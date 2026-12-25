<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyediakan URL gambar dari kolom image_path.
 * Nilai lama berupa URL penuh (data contoh) dibiarkan apa adanya;
 * path berkas hasil unggahan diterjemahkan melalui disk dari konfigurasi.
 */
trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        $path = $this->image_path;

        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk(config('filesystems.default'))->url($path);
    }

    /** Hapus berkas gambar lama dari disk (aman bila berupa URL eksternal). */
    public function deleteImageFile(): void
    {
        $path = $this->image_path;

        if ($path && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
