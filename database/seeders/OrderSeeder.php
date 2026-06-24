<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\User;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Crear algunos usuarios adicionales si no existen muchos clientes
        $clientesExistentes = User::where('rol_id', 2)->count();
        if ($clientesExistentes < 5) {
            $nombres = ['Maria Garcia', 'Carlos Rodriguez', 'Ana Martinez', 'Luis Hernandez', 'Sofia Lopez'];
            foreach ($nombres as $nombre) {
                User::create([
                    'name' => $nombre,
                    'email' => strtolower(str_replace(' ', '.', $nombre)) . '@example.com',
                    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                    'rol_id' => 2,
                    'dni' => rand(10000000, 99999999),
                    'telefono' => '9' . rand(10000000, 99999999),
                ]);
            }
        }

        $users = User::where('rol_id', 2)->get();
        $productos = Producto::all();
        if ($productos->isEmpty()) return;

        $estados = ['pendiente', 'pagado', 'enviado', 'completado', 'cancelado'];

        for ($i = 0; $i < 30; $i++) {
            $user = $users->random();
            $status = $estados[array_rand($estados)];
            $fecha = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23));
            
            $venta = Venta::create([
                'user_id' => $user->id,
                'fecha_venta' => $fecha,
                'total' => 0,
                'estado' => $status,
                'metodo_pago' => rand(0, 1) ? 'Tarjeta' : 'PayPal',
                'costo_envio' => 0,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ]);

            $numItems = rand(1, 4);
            $total = 0;
            $items = $productos->random($numItems);

            foreach ($items as $prod) {
                $cant = rand(1, 3);
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $prod->id,
                    'cantidad' => $cant,
                    'precio_unitario' => $prod->precio,
                    'created_at' => $fecha,
                    'updated_at' => $fecha,
                ]);
                $total += ($prod->precio * $cant);
            }

            $venta->update(['total' => $total]);
        }
    }
}
