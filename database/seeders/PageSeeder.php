<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\DemoData;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $hero = DemoData::hero();
        $sambutan = DemoData::sambutan();
        $visiMisi = DemoData::visiMisi();

        $misi = collect($visiMisi['misi'])
            ->map(fn (string $item, int $index) => ($index + 1).'. '.$item)
            ->implode("\n");

        $pages = [
            [
                'key' => 'hero',
                'title' => $hero['title'],
                'body' => $hero['subtitle'],
                'image_path' => $hero['image'],
            ],
            [
                'key' => 'sambutan',
                'title' => 'Sambutan Rektor',
                'body' => $sambutan['body']."\n\n— {$sambutan['name']}, {$sambutan['role']}",
                'image_path' => $sambutan['image'],
            ],
            [
                'key' => 'visi_misi',
                'title' => 'Visi & Misi',
                'body' => "Visi:\n{$visiMisi['visi']}\n\nMisi:\n{$misi}",
                'image_path' => $visiMisi['image'],
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['key' => $page['key']], $page);
        }
    }
}
