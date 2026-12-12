<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'titulo',
        'contenido',
        'imagen_url',
        'user_id',
        'category_id',
        'estado'
    ];

    // El post pertenece al usuario que lo redactó
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // El post pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // El post tiene muchos comentarios
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // El post comparte muchas etiquetas (Muchos a Muchos)
    public function tags()
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    // Imagen lista para el src: si es una URL la uso tal cual, si es una foto de public/img le armo la ruta.
    // Si no tiene imagen va una por defecto. En la vista se usa $post->imagen_src
    public function getImagenSrcAttribute()
    {
        if (!$this->imagen_url) {
            return 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?w=500';
        }

        return str_starts_with($this->imagen_url, 'http') ? $this->imagen_url : asset($this->imagen_url);
    }

    // Para no repetir el where('estado', 'publicado') en todos lados -> Post::publicados()
    public function scopePublicados($query)
    {
        return $query->where('estado', 'publicado');
    }
}
