<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppPoster extends Model
{
    protected $fillable = [
        'image_path',
        'original_name',
    ];
}