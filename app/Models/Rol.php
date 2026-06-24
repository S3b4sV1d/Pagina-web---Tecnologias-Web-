<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;
    protected $table = 'roles';
    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = ['nombre_rol', 'descripcion'];

    /**
     * Relación uno a muchos con Usuarios que poseen este rol.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
