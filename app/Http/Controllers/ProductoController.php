<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Muestra la vista principal del catálogo de productos.
     */
    public function index()
    {
        return view('pages.productos');
    }

    /**
     * Proporciona la lista de productos en formato JSON para el catálogo dinámico.
     * Incluye el mapeo de carpetas de imágenes según la categoría.
     */
    public function api()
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
            $folder = $folderMap[$p->categoria->nombre ?? ''] ?? 'products';

            return [
                'id' => $p->id,
                'name' => $p->nombre,
                'description' => $p->descripcion,
                'price' => $p->precio,
                'category' => $p->categoria->nombre ?? 'Sin Categoría',
                'image' => 'img/' . $folder . '/' . basename($p->imagen),
                'rating' => $p->rating ?? 0,
                'stock' => $p->stock
            ];
        }));
    }
}

