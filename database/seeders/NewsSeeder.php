<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use App\Support\DemoData;
use Illuminate\Database\Seeder;
use RuntimeException;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::where('email', config('seed-users.editor.email'))->first();

        if (! $editor) {
            throw new RuntimeException('Akun editor belum ada. Jalankan UserSeeder terlebih dahulu.');
        }

        foreach (DemoData::news() as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'image_path' => $item['image'],
                    'published_at' => $item['published_at'],
                    'user_id' => $editor->id,
                ],
            );
        }
    }
}
