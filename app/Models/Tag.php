<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['nombre'];

    // Una etiqueta puede estar en muchas publicaciones (muchos a muchos con post_tag)
    public function posts()
    {
        return $this->belongsToMany(Post::class)->withTimestamps();
    }
}
