<?php

namespace App\Models;
use App\Models\Concerns\HasImageUrl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** @use HasFactory<\Database\Factories\PageFactory> */
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'key',
        'title',
        'body',
        'image_path',
    ];

    public function getRouteKeyName(): string
    {
        return 'key';
    }

    public static function findByKey(string $key): ?self
    {
        return static::where('key', $key)->first();
    }

    /**
     * Uraikan isi halaman visi_misi menjadi visi dan daftar misi.
     * Format isi: "Visi:\n... \n\nMisi:\n1. ...\n2. ..."
     *
     * @return array{visi: string, misi: array<int, string>}
     */
    public function visiMisi(): array
    {
        $visi = trim(preg_replace('/^Visi:\s*/', '', $this->body) ?? $this->body);
        $misi = [];

        if (preg_match('/Misi:\s*(.+)/s', $this->body, $matches)) {
            $misi = collect(preg_split('/\n/', trim($matches[1])) ?: [])
                ->map(fn (string $line) => trim(preg_replace('/^\d+\.\s*/', '', trim($line)) ?? $line))
                ->filter()
                ->values()
                ->all();
        }

        if (preg_match('/^(.*?)\n\s*Misi:/s', $this->body, $matches)) {
            $visi = trim(preg_replace('/^Visi:\s*/', '', trim($matches[1])) ?? trim($matches[1]));
        }

        return ['visi' => $visi, 'misi' => $misi];
    }
}
