<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role_id' => 'integer',
        ];
    }

    // Un usuario pertenece a un Rol
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Un usuario puede escribir muchos Posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Un usuario puede dejar muchos comentarios
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // helpers para preguntar el rol sin comparar numeros en las vistas
    public function esAdmin()
    {
        return $this->role_id === Role::ADMIN;
    }

    public function esEditor()
    {
        return $this->role_id === Role::EDITOR;
    }

    public function esEspectador()
    {
        return $this->role_id === Role::ESPECTADOR;
    }
}
