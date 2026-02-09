<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'name', 
        'category', 
        'video', 
        'image', 
        'ingredients', 
        'steps', 
        'calories', 
        'user_id'
    ];

    protected $casts = [
        'ingredients' => 'array',
        'steps' => 'array',
    ];
}