<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Producto extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'nombre',
        'slug',
        'sku',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'marca',
        'modelo',
        'estado',
        'rating',
        'categoria_id'
    ];

    /**
     * Genera automáticamente slug y SKU al crear o cuando cambia el nombre.
     */
    protected static function booted(): void
    {
        static::creating(function (self $producto) {
            if (empty($producto->slug)) {
                $producto->slug = Str::slug($producto->nombre);
            }
            if (empty($producto->sku)) {
                $producto->sku = strtoupper('PRD-' . Str::random(8));
            }
        });

        static::updating(function (self $producto) {
            if ($producto->isDirty('nombre') && ! $producto->isDirty('slug')) {
                $producto->slug = Str::slug($producto->nombre);
            }
        });
    }

    /**
     * Relación muchos a uno con la Categoría del producto.
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Relación uno a muchos con DetalleVenta.
     */
    public function detalleVenta()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    /**
     * Relación uno a muchos con los elementos del Carrito.
     */
    public function carritos()
    {
        return $this->hasMany(Carrito::class);
    }
}
