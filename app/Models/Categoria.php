<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Categoria extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'nombre',
        'slug',
        'estado'
    ];

    /**
     * Genera automáticamente el slug a partir del nombre si no se proporciona.
     * Se ejecuta al crear o actualizar una categoría.
     */
    protected static function booted(): void
    {
        static::creating(function (self $categoria) {
            if (empty($categoria->slug)) {
                $categoria->slug = Str::slug($categoria->nombre);
            }
        });

        static::updating(function (self $categoria) {
            if ($categoria->isDirty('nombre') && ! $categoria->isDirty('slug')) {
                $categoria->slug = Str::slug($categoria->nombre);
            }
        });
    }

    /**
     * Relación uno a muchos con Productos pertenecientes a esta categoría.
     */
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
