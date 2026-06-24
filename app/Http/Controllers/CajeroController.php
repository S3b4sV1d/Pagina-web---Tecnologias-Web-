<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Support\Facades\DB;

class CajeroController extends Controller
{
    public function dashboard()
    {
        return view('cajero.dashboard');
    }

    public function getProducts()
    {
        $productos = Producto::with('categoria')
            ->where('stock', '>', 0)
            ->get();

        return response()->json($productos->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->nombre,
                'category' => $p->categoria->nombre ?? 'Sin Categoría',
                'price' => $p->precio,
                'stock' => $p->stock,
                'image' => $p->imagen,
            ];
        }));
    }

    public function buscarProducto(Request $request)
    {
        $producto = Producto::where('nombre', 'LIKE', '%' . $request->buscar . '%')
            ->orWhere('id', $request->buscar)
            ->first();

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ]);
        }

        return response()->json([
            'success' => true,
            'producto' => $producto
        ]);
    }

    public function registrarVenta(Request $request)
    {
        $request->validate([
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',

            'tipo_cliente' => 'required|string',
            'tipo_comprobante' => 'required|string|in:Boleta,Factura',
            'documento_cliente' => 'nullable|string',
            'nombre_cliente' => 'required|string',
            'correo_cliente' => 'nullable|email',
            'telefono_cliente' => 'nullable|string',

            'metodo_pago' => 'required|string',
            'monto_recibido' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $total = 0;

            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['id']);

                if ($producto->stock < $item['cantidad']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stock insuficiente para ' . $producto->nombre
                    ]);
                }

                $total += $producto->precio * $item['cantidad'];
            }

            $subtotal = round($total / 1.18, 2);
            $igv = round($total - $subtotal, 2);

            $montoRecibido = $request->monto_recibido;
            $vuelto = 0;

            if ($request->metodo_pago === 'Efectivo') {
                if ($montoRecibido < $total) {
                    return response()->json([
                        'success' => false,
                        'message' => 'El monto recibido es menor al total.'
                    ]);
                }

                $vuelto = round($montoRecibido - $total, 2);
            }

            $venta = Venta::create([
                'user_id' => auth()->id(),
                'fecha_venta' => now(),
                'total' => $total,
                'subtotal' => $subtotal,
                'igv' => $igv,
                'estado' => 'completado',
                'metodo_pago' => $request->metodo_pago,

                'tipo_cliente' => $request->tipo_cliente,
                'tipo_comprobante' => $request->tipo_comprobante,
                'documento_cliente' => $request->documento_cliente,
                'nombre_cliente' => $request->nombre_cliente,
                'correo_cliente' => $request->correo_cliente,
                'telefono_cliente' => $request->telefono_cliente,

                'monto_recibido' => $montoRecibido,
                'vuelto' => $vuelto,
            ]);

            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['id']);

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $producto->precio,
                ]);

                $producto->stock -= $item['cantidad'];
                $producto->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Venta registrada correctamente',
                'venta_id' => $venta->id,
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $total,
                'vuelto' => $vuelto,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al registrar venta: ' . $e->getMessage()
            ], 500);
        }
    }
    public function buscarPorCodigo(Request $request)
    {
        $producto = Producto::where('codigo_barra', $request->codigo)->first();

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado'
            ]);
        }

        return response()->json([
            'success' => true,
            'producto' => [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'stock' => $producto->stock,
            ]
        ]);
    }
}