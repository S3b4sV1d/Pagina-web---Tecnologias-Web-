<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'dni',
        'telefono',
        'fecha_nacimiento',
        'sexo',
        'google_id',
        'avatar',
        'rol_id'
    ];

    /**
     * Relación uno a muchos con Direcciones.
     */
    public function direcciones()
    {
        return $this->hasMany(Direccion::class);
    }

    /**
     * Los atributos que deben ocultarse para la serialización.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Los atributos que deben ser casteados.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relación muchos a uno con el Rol (tipo de usuario).
     */
    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }

    /**
     * Relación uno a muchos con Ventas (pedidos realizados).
     */
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    /**
     * Relación uno a muchos con el Carrito de compras.
     */
    public function carritos()
    {
        return $this->hasMany(Carrito::class);
    }
    public function getAvatarUrlAttribute()
{
    if (!$this->avatar) {
        return null;
    }

    // Avatar de Google
    if (Str::startsWith($this->avatar, ['http://', 'https://'])) {
        return $this->avatar;
    }

    // Avatar local en public/avatars
    return asset($this->avatar);
}
}
