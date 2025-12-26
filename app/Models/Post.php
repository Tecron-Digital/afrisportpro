<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'author',
        'status',
        'tags',
        'category_id',
        'featured_image',
        'slug',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    function category()
    {
        return $this->belongsTo(PostCategory::class);
    }
}
