<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    protected $fillable = [
        'fullname',
        'email',
        'phone',
        'city',
        'person',
        'checkIn',
        'roomType',
        'requests',
    ];
}
