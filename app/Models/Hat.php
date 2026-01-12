<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hat extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'price',
        'description',
        'image'
    ];
}
