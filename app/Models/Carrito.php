<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carritos';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'user_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
    ];

    /**
     * Relación muchos a uno con el Usuario dueño del carrito.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación muchos a uno con el Producto añadido al carrito.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    /** Subtotal de este ítem */
    public function getSubtotalAttribute(): float
    {
        return (float) $this->cantidad * (float) $this->precio_unitario;
    }
}
