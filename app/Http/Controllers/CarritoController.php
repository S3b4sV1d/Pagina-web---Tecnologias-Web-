<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrito;
use App\Models\Producto;

class CarritoController extends Controller
{
    /**
     * Agrega un producto al carrito de compras almacenado en la sesión.
     */
    public function agregar($id)
    {
        $producto = \App\Models\Producto::findOrFail($id);

        //$carrito = session()->get('carrito', []);
        

        //if(isset($carrito[$id])) {
        //    $carrito[$id]['cantidad']++;
        //} else {
        //    $carrito[$id] = [
        //        "nombre" => $producto->nombre,
        //        "precio" => $producto->precio,
        //        "cantidad" => 1
        //    ];
        //}

        //if (!auth()->check()) {
       //     return redirect()->route('login')
        //        ->with('error', 'Debes iniciar sesión para agregar productos al carrito.');
        //}

        // 3. Buscar si este producto ya está en el carrito del usuario
        $item = Carrito::where('user_id', auth()->id())
            ->where('producto_id', $producto->id)
            ->first();

        // 4. Si ya existe, aumentar cantidad
        if ($item) {
            $item->cantidad += 1;
            $item->save();
        } 
        // 5. Si no existe, crear nuevo registro
        else {
            Carrito::create([
                'user_id' => auth()->id(),
                'producto_id' => $producto->id,
                'cantidad' => 1,
                'precio_unitario' => $producto->precio,
            ]);
        }
        //session()->put('carrito', $carrito);

        return response()->json([
        'success' => true,
        'message' => 'Producto agregado al carrito'
    ]);
    }
    public function obtener()
    {
        if (!auth()->check()) {
            return response()->json([
                'items' => [],
                'cantidad' => 0,
                'total' => 0,
            ]);
        }
        $items = Carrito::with('producto.categoria')
            ->where('user_id', auth()->id())
            ->get();

        return response()->json([
            'items' => $items,
            'cantidad' => $items->sum('cantidad'),
            'total' => $items->sum(function ($item) {
                return $item->cantidad * $item->precio_unitario;
            }),
        ]);
    }
    public function actualizar(Request $request, $id)
{
    $request->validate([
        'delta' => 'required|integer',
    ]);

    $item = Carrito::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $item->cantidad += (int) $request->delta;

    if ($item->cantidad <= 0) {
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado del carrito',
        ]);
    }

    $item->save();

    return response()->json([
        'success' => true,
        'message' => 'Cantidad actualizada',
        'cantidad' => $item->cantidad,
    ]);
    }
    public function sincronizar(Request $request)
{
    if (!auth()->check()) {
        return response()->json([
            'success' => false,
            'message' => 'No autenticado',
        ], 401);
    }

    $items = $request->input('items', []);

    if (empty($items)) {
        return response()->json([
            'success' => true,
            'message' => 'No hay productos para sincronizar',
        ]);
    }

    foreach ($items as $item) {
        if (!isset($item['id'])) {
            continue;
        }

        $producto = Producto::find($item['id']);

        if (!$producto) {
            continue;
        }

        $cantidad = isset($item['qty']) ? (int) $item['qty'] : 1;

        if ($cantidad < 1) {
            $cantidad = 1;
        }

        $carrito = Carrito::firstOrNew([
            'user_id' => auth()->id(),
            'producto_id' => $producto->id,
        ]);

        $carrito->cantidad = $carrito->exists
            ? $carrito->cantidad + $cantidad
            : $cantidad;

        $carrito->precio_unitario = $producto->precio;
        $carrito->save();
    }

    return response()->json([
        'success' => true,
        'message' => 'Carrito sincronizado correctamente',
    ]);
}
}
