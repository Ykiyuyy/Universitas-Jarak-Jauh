<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\News;
use App\Models\Page;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $hero = Page::findByKey('hero');
        $sambutan = Page::findByKey('sambutan');
        $visiMisiPage = Page::findByKey('visi_misi');

        return view('home', [
            'hero' => [
                'title' => $hero?->title ?? 'Belajar dari Mana Saja, Lulus dengan Kualitas Nyata',
                'subtitle' => $hero?->body ?? '',
                'image' => $hero?->image_url,
                'stats' => [
                    ['value' => number_format(News::published()->count(), 0, ',', '.'), 'label' => 'Berita Terbit'],
                    ['value' => number_format(StudyProgram::count(), 0, ',', '.'), 'label' => 'Program Studi'],
                    ['value' => number_format(Faq::published()->count(), 0, ',', '.'), 'label' => 'Pertanyaan FAQ'],
                ],
            ],
            'sambutan' => $sambutan,
            'visiMisi' => $visiMisiPage?->visiMisi() ?? ['visi' => '', 'misi' => []],
            'news' => News::published()->with('user')->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::published()->latest('published_at')->take(3)->get(),
            'programs' => StudyProgram::orderBy('id')->get(),
            'facilities' => Facility::orderBy('id')->get(),
        ]);
    }
}
