<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'user_id',
        'fecha_venta',
        'total',
        'subtotal',
        'igv',
        'estado',
        'metodo_pago',
        'direccion_id',
        'costo_envio',
        'voucher_sent_at',
        'tipo_cliente',
        'documento_cliente',
        'nombre_cliente',
        'correo_cliente',
        'telefono_cliente',
        'monto_recibido',
        'vuelto',
    ];

    /**
     * Los atributos que deben ser casteados.
     */
    protected $casts = [
        'fecha_venta' => 'datetime',
        'voucher_sent_at' => 'datetime',
    ];

    /**
     * Estados posibles para el campo 'estado'.
     * Úsalos como: Venta::ESTADO_PENDIENTE, etc.
     */
    const ESTADO_PENDIENTE   = 'pendiente';
    const ESTADO_PAGADO      = 'pagado';
    const ESTADO_ENVIADO     = 'enviado';
    const ESTADO_COMPLETADO  = 'completado';
    const ESTADO_CANCELADO   = 'cancelado';

    /**
     * Relación muchos a uno con el Usuario que realizó la compra.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación muchos a uno con la Dirección de envío seleccionada.
     */
    public function direccion()
    {
        return $this->belongsTo(Direccion::class);
    }

    /**
     * Relación uno a muchos con los productos específicos de esta venta.
     */
    public function detalleVenta()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    /** 
     * Accesor para obtener el Total incluyendo el costo de envío.
     */
    public function getTotalConEnvioAttribute(): float
    {
        return (float) $this->total + (float) $this->costo_envio;
    }
}
