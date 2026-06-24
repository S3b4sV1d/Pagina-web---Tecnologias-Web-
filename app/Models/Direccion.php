<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Direccion extends Model
{
    use HasFactory;

    protected $table = 'direcciones';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'user_id',
        'nombre_direccion',
        'direccion',
        'distrito',
        'ciudad',
        'codigo_postal',
        'referencia',
        'principal',
        'activo'
    ];

    /**
     * Relación muchos a uno con el Usuario dueño de la dirección.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accesor para verificar si la dirección es la principal.
     */
    public function getEsPrincipalAttribute(): bool
    {
        return (bool) $this->principal;
    }
}
