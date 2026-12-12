<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Ids fijos de los roles, asi no ando poniendo 1, 2, 3 sueltos por todo el codigo
    const ADMIN = 1;
    const EDITOR = 2;
    const ESPECTADOR = 3;

    // el id lo dejo cargable porque en el seeder los creo con el id fijo
    protected $fillable = ['id', 'nombre'];

    // Un rol contiene a muchos usuarios
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
