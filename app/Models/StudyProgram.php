<?php

namespace App\Models;
use App\Models\Concerns\HasImageUrl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    /** @use HasFactory<\Database\Factories\StudyProgramFactory> */
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'name',
        'slug',
        'level',
        'description',
        'image_path',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
