<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Page;
use App\Models\StudyProgram;
use Illuminate\View\View;

class PageController extends Controller
{
    public function profil(): View
    {
        $visiMisiPage = Page::findByKey('visi_misi');

        return view('profil', [
            'visiMisi' => $visiMisiPage?->visiMisi() ?? ['visi' => '', 'misi' => []],
            'sambutan' => Page::findByKey('sambutan'),
            'sejarah' => 'Universitas Jarak Jauh Nusantara (fiktif) didirikan pada tahun 2008 sebagai respons atas tingginya permintaan pendidikan tinggi di daerah yang belum terjangkau perguruan tinggi konvensional. Berawal dari 3 program studi dengan 850 mahasiswa, universitas ini kini melayani lebih dari 25.000 mahasiswa aktif di seluruh Indonesia dan perwakilan di luar negeri. Seluruh layanan akademik — registrasi, perkuliahan, ujian, hingga wisuda — dirancang agar dapat diakses sepenuhnya secara daring.',
            'nilai' => ['Inklusif', 'Berkualitas', 'Fleksibel', 'Berintegritas', 'Kolaboratif'],
        ]);
    }

    public function programStudi(): View
    {
        return view('program-studi', [
            'programs' => StudyProgram::orderBy('id')->get(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('fasilitas', [
            'facilities' => Facility::orderBy('id')->get(),
        ]);
    }
}
