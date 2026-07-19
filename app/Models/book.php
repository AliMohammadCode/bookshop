<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'price',
        'stock',
        'slug',
        'image',
        'category_id',
        'show_on_home'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}