<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Support\DemoData;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (DemoData::facilities() as $facility) {
            Facility::updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'description' => $facility['description'],
                    'image_path' => $facility['image'],
                ],
            );
        }
    }
}
