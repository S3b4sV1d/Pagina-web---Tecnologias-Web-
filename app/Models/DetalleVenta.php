<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'venta_id',
        'producto_id',
        'cantidad',
        'precio_unitario'
    ];

    /**
     * Relación muchos a uno con la Venta (pedido) principal.
     */
    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    /**
     * Relación muchos a uno con el Producto vendido.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
