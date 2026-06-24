<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Obtiene estadísticas generales para el dashboard (ventas, pedidos, categorías).
     */
    public function getStats()
    {
        $totalVentas = \App\Models\Venta::where('estado', '!=', 'cancelado')->sum('total');
        $productosVendidos = \App\Models\DetalleVenta::whereHas('venta', function($q){
            $q->where('estado', '!=', 'cancelado');
        })->sum('cantidad');
        $pedidosCompletados = \App\Models\Venta::where('estado', 'completado')->count();
        $pedidosPendientes = \App\Models\Venta::where('estado', 'pendiente')->count();

        $categorias = Categoria::withCount('productos')->get()->map(function ($cat) {
            return [
                'name' => $cat->nombre,
                'units' => \App\Models\DetalleVenta::whereHas('producto', function($q) use ($cat) {
                    $q->where('categoria_id', $cat->id);
                })->sum('cantidad') ?: 0,
                'percentage' => 0 
            ];
        });

        return response()->json([
            'success' => true,
            'totalVentas' => number_format($totalVentas, 2, '.', ''),
            'productosVendidos' => (int)$productosVendidos,
            'pedidosCompletados' => $pedidosCompletados,
            'pedidosPendientes' => $pedidosPendientes,
            'categorias' => $categorias
        ]);
    }

    /**
     * Obtiene la lista completa de productos para la tabla de administración.
     */
    public function getProducts()
    {
        $productos = Producto::with('categoria')->get();
        return response()->json($productos->map(function ($p) {
            $folderMap = [
                'Ropa' => 'Ropa',
                'Electrónica' => 'Electronica',
                'Computadoras y Laptops' => 'Computadoras y laptops',
                'Accesorios de Cómputo' => 'Accesorios de computo',
                'Periféricos' => 'Perifericos',
                'Telefonía' => 'Telefonia',
                'Hogar y Oficina' => 'Hogar y oficina',
                'Audio y Sonido' => 'Audio y sonido',
                'Gaming' => 'Gaming',
                'Accesorios Personales' => 'Accesorios personales'
            ];
            $folder = $folderMap[$p->categoria->nombre ?? ''] ?? 'Ropa';
            return [
                'id' => $p->id,
                'name' => $p->nombre,
                'category' => $p->categoria->nombre ?? 'Sin Categoría',
                'price' => $p->precio,
                'stock' => $p->stock,
                'image' => 'img/' . $folder . '/' . basename($p->imagen),
                'status' => 'active'
            ];
        }));
    }

    /**
     * Obtiene los datos de un producto específico para edición.
     */
    public function getProduct($id)
    {
        $p = Producto::findOrFail($id);
        return response()->json([
            'id' => $p->id,
            'name' => $p->nombre,
            'category_id' => $p->categoria_id,
            'price' => $p->precio,
            'stock' => $p->stock,
            'description' => $p->descripcion,
            'image' => $p->imagen
        ]);
    }

    /**
     * Obtiene todas las categorías disponibles.
     */
    public function getCategories()
    {
        return response()->json(Categoria::all()->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->nombre
            ];
        }));
    }

    /**
     * Obtiene la lista de todos los pedidos registrados.
     */
    public function getOrders()
    {
        $ventas = \App\Models\Venta::with('user')->orderBy('fecha_venta', 'desc')->get();
        return response()->json($ventas->map(function ($v) {
            return [
                'id' => $v->id,
                'order_number' => 'ORD-' . str_pad($v->id, 5, '0', STR_PAD_LEFT),
                'customer_name' => $v->user->name ?? 'Invitado',
                'user_id' => $v->user_id,
                'date' => $v->fecha_venta->format('Y-m-d'),
                'total' => $v->total,
                'status' => $v->estado
            ];
        }));
    }

    /**
     * Obtiene detalles específicos de un pedido (productos, cliente, dirección).
     */
    public function getOrderDetails($id)
    {
        try {
            $v = \App\Models\Venta::with(['detalleVenta.producto', 'user', 'direccion'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'order_number' => 'ORD-' . str_pad($v->id, 5, '0', STR_PAD_LEFT),
                'date' => $v->fecha_venta ? $v->fecha_venta->format('d/m/Y') : 'N/A',
                'status' => $v->estado,
                'customer' => [
                    'name' => $v->user->name ?? 'Invitado',
                    'email' => $v->user->email ?? 'N/A',
                    'phone' => $v->user->telefono ?? 'N/A'
                ],
                'shipping' => [
                    'address' => $v->direccion ? $v->direccion->direccion : 'Dirección no especificada'
                ],
                'items' => $v->detalleVenta->map(function($i) {
                    return [
                        'name' => $i->producto->nombre ?? 'Producto desconocido',
                        'qty' => $i->cantidad,
                        'price' => (float)$i->precio_unitario,
                        'subtotal' => (float)($i->cantidad * $i->precio_unitario)
                    ];
                }),
                'subtotal' => (float)$v->total,
                'total' => (float)$v->total
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar detalles: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Registra un nuevo producto o actualiza uno existente.
     */
    public function addProduct(Request $request)
    {
        $id = $request->input('id');
        if ($id) {
            $producto = Producto::findOrFail($id);
        } else {
            $producto = new Producto();
        }

        $producto->nombre = $request->name;
        $producto->categoria_id = $request->category_id;
        $producto->precio = $request->price;
        $producto->stock = $request->stock;
        $producto->descripcion = $request->description;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img/uploads'), $imageName);
            $producto->imagen = 'uploads/' . $imageName;
        }

        $producto->save();

        return response()->json(['success' => true, 'message' => $id ? 'Producto actualizado' : 'Producto registrado']);
    }

    /**
     * Actualiza el estado de un pedido (ej: de pendiente a enviado).
     */
    public function updateOrderStatus(Request $request)
    {
        $v = \App\Models\Venta::findOrFail($request->id);
        $v->estado = $request->status;
        $v->save();
        
        return response()->json(['success' => true, 'message' => 'Estado actualizado a ' . $request->status]);
    }

    /**
     * Elimina un producto de la base de datos.
     */
    public function deleteProduct($id)
    {
        $p = Producto::findOrFail($id);
        $p->delete();
        return response()->json(['success' => true, 'message' => 'Producto eliminado']);
    }
}
