<?php

namespace App\Models;
use App\Models\Concerns\HasImageUrl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    /** @use HasFactory<\Database\Factories\FacilityFactory> */
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
