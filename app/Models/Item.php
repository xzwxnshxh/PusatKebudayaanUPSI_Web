<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'quantity',
        'status',
        'image_url',
        'image_urls',
    ];

    protected $casts = [
        'image_urls' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}