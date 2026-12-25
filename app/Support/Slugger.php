<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slugger
{
    /**
     * Buat slug unik untuk model tertentu. Bila slug dasar sudah dipakai
     * (oleh data lain), tambahkan akhiran -2, -3, dan seterusnya.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(string $modelClass, string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: 'konten';
        $candidate = $slug;
        $counter = 1;

        while ($modelClass::query()
            ->where('slug', $candidate)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $counter++;
            $candidate = $slug.'-'.$counter;
        }

        return $candidate;
    }
}
