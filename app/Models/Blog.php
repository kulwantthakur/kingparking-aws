<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends BaseModel
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'blog'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $title = preg_replace("/\([^)]+\)/", "", $blog->title);
            $slug = Str::slug($title);
            $blog->slug = $slug;
        });
    }

}
