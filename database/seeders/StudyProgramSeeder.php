<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Support\DemoData;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (DemoData::programs() as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                [
                    'name' => $program['name'],
                    'level' => $program['level'],
                    'description' => $program['description'],
                    'image_path' => $program['image'],
                ],
            );
        }
    }
}
