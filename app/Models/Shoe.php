<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shoe extends Model
{
    use HasFactory;

    protected $fillable = [
    'name',
    'brand',
    'price',
    'description',
    'image',
];
 public function carts()
    {
        return $this->hasMany(\App\Models\Cart::class);
    }
}