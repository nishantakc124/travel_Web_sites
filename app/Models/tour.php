<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tour extends Model
{
        protected $fillable = [
        'title',
        'short_description',
        'description',
        'featured_image_1',
        'status',
        'slug',
        'published',
        'time',
        'people',
    ];
}
