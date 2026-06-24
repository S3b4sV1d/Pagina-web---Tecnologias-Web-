<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Carrito;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Procesa la orden de compra final.
     */
    public function procesar(Request $request)
    {
        $direccion_id = $request->input('direccion_id');
        $metodo_pago = $request->input('metodo_pago', 'Tarjeta');

        try {
            DB::beginTransaction();

            // Obtener carrito directamente desde la BD
            $carrito = Carrito::with('producto')
                ->where('user_id', auth()->id())
                ->get();

            if ($carrito->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El carrito está vacío'
                ], 400);
            }

            $total = 0;

            foreach ($carrito as $item) {
                $total += $item->precio_unitario * $item->cantidad;
            }

            // Crear venta
            $venta = Venta::create([
                'user_id'      => auth()->id(),
                'fecha_venta'  => now(),
                'total'        => $total,
                'estado'       => Venta::ESTADO_PENDIENTE,
                'metodo_pago'  => $metodo_pago,
                'direccion_id' => $direccion_id,
                'costo_envio'  => 0,
            ]);

            // Crear detalles de venta
            foreach ($carrito as $item) {
                DetalleVenta::create([
                    'venta_id'        => $venta->id,
                    'producto_id'     => $item->producto_id,
                    'cantidad'        => $item->cantidad,
                    'precio_unitario' => $item->precio_unitario,
                ]);
            }

            // Vaciar carrito después de comprar
            Carrito::where('user_id', auth()->id())->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $venta->id,
                'message' => 'Compra realizada correctamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error en checkout: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la compra: ' . $e->getMessage()
            ], 500);
        }
    }
}