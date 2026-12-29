<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use App\Support\DemoData;
use Illuminate\Database\Seeder;
use RuntimeException;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::where('email', config('seed-users.editor.email'))->first();

        if (! $editor) {
            throw new RuntimeException('Akun editor belum ada. Jalankan UserSeeder terlebih dahulu.');
        }

        foreach (DemoData::announcements() as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'body' => $item['body'],
                    'published_at' => $item['published_at'],
                    'user_id' => $editor->id,
                ],
            );
        }
    }
}
