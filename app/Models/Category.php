<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nombre', 'slug'];

    // Una categoria tiene muchas publicaciones
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
