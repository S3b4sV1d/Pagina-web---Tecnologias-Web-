<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ChatBotController extends Controller
{
    private const SALUDOS = ['hola', 'buenas', 'buenos dias', 'buenas tardes', 'buenas noches', 'hello', 'hi', 'que tal'];

    private const AYUDA = ['ayuda', 'help', 'comandos', 'funciones', 'que puedes hacer', 'que haces'];

    private const PRECIO = ['precio', 'cuesta', 'vale', 'costo', 'cuanto', 'cuánto', 'valor'];

    private const STOCK = ['stock', 'disponible', 'disponibilidad', 'unidades', 'hay', 'quedan', 'existencias'];

    private const DESCRIPCION = ['descripcion', 'descripción', 'detalle', 'detalles', 'informacion', 'información', 'caracteristicas', 'características'];

    private const LISTA = ['productos', 'catalogo', 'catálogo', 'lista', 'listar'];

    private const STOP_WORDS = [
        'el', 'la', 'los', 'las', 'un', 'una', 'unos', 'unas', 'de', 'del', 'al', 'y', 'o',
        'en', 'con', 'por', 'para', 'que', 'cual', 'cuál', 'me', 'te', 'dime', 'dame', 'ver',
        'mostrar', 'muestrame', 'muéstrame', 'quiero', 'saber', 'necesito', 'consultar',
    ];

    public function responder(Request $request)
    {
        $mensaje = $this->normalize($request->input('mensaje', ''));

        if ($mensaje === '') {
            return response()->json([
                'respuesta' => $this->mensajeNoEntendido(),
            ]);
        }

        if ($this->coincideAlguno($mensaje, self::SALUDOS)) {
            return response()->json([
                'respuesta' => "¡Hola! 👋 Soy el asistente de Trux-up.\n\n"
                    . "Puedo ayudarte con precios, stock y descripciones de productos.\n"
                    . "Escribe *ayuda* para ver ejemplos.",
            ]);
        }

        if ($this->coincideAlguno($mensaje, self::AYUDA)) {
            return response()->json([
                'respuesta' => $this->mensajeAyuda(),
            ]);
        }

        if ($this->coincideAlguno($mensaje, self::LISTA)) {
            return response()->json([
                'respuesta' => $this->listarProductos(),
            ]);
        }

        $intencion = $this->detectarIntencion($mensaje);
        $busqueda = $this->extraerBusquedaProducto($mensaje, $intencion);
        $resultado = $this->buscarProductos($busqueda);

        if ($resultado['tipo'] === 'ninguno') {
            if ($intencion) {
                return response()->json([
                    'respuesta' => "No encontré ese producto. 🔍\n\n"
                        . "Prueba con parte del nombre, el nombre completo o el SKU.\n"
                        . "Ejemplo: *precio nike air max* o *stock PRD-ABC12345*\n\n"
                        . "Escribe *productos* para ver el catálogo.",
                ]);
            }

            return response()->json([
                'respuesta' => $this->mensajeNoEntendido(),
            ]);
        }

        if ($resultado['tipo'] === 'ambiguo') {
            return response()->json([
                'respuesta' => "Encontré varios productos parecidos:\n\n"
                    . $this->formatearSugerencias($resultado['productos'])
                    . "\nSé más específico o usa el SKU.",
            ]);
        }

        $producto = $resultado['producto'];

        return response()->json([
            'respuesta' => match ($intencion) {
                'precio' => "💲 {$producto->nombre} cuesta S/. " . number_format((float) $producto->precio, 2),
                'stock' => $this->respuestaStock($producto),
                'descripcion' => "📋 {$producto->nombre}\n\n" . ($producto->descripcion ?: 'Sin descripción disponible.'),
                default => $this->resumenProducto($producto),
            },
        ]);
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');
        $text = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'],
            ['a', 'e', 'i', 'o', 'u', 'u', 'n'],
            $text
        );

        return preg_replace('/\s+/', ' ', $text) ?? '';
    }

    private function coincideAlguno(string $mensaje, array $palabras): bool
    {
        foreach ($palabras as $palabra) {
            if ($mensaje === $palabra || str_contains($mensaje, $palabra)) {
                return true;
            }
        }

        return false;
    }

    private function detectarIntencion(string $mensaje): ?string
    {
        if ($this->coincideAlguno($mensaje, self::PRECIO)) {
            return 'precio';
        }

        if ($this->coincideAlguno($mensaje, self::STOCK)) {
            return 'stock';
        }

        if ($this->coincideAlguno($mensaje, self::DESCRIPCION)) {
            return 'descripcion';
        }

        return null;
    }

    private function extraerBusquedaProducto(string $mensaje, ?string $intencion): string
    {
        $busqueda = $mensaje;

        $palabrasQuitar = array_merge(
            self::STOP_WORDS,
            self::SALUDOS,
            self::PRECIO,
            self::STOCK,
            self::DESCRIPCION,
            self::AYUDA,
            self::LISTA
        );

        foreach ($palabrasQuitar as $palabra) {
            $busqueda = preg_replace('/\b' . preg_quote($palabra, '/') . '\b/u', ' ', $busqueda) ?? $busqueda;
        }

        $busqueda = trim(preg_replace('/\s+/', ' ', $busqueda) ?? '');

        if ($busqueda !== '') {
            return $busqueda;
        }

        return $intencion ? '' : $mensaje;
    }

    /**
     * @return array{tipo: string, producto?: Producto, productos?: \Illuminate\Support\Collection}
     */
    private function buscarProductos(string $busqueda): array
    {
        if ($busqueda === '') {
            return ['tipo' => 'ninguno'];
        }

        $productos = Producto::query()
            ->where('estado', true)
            ->get();

        $puntuados = [];

        foreach ($productos as $producto) {
            $puntaje = $this->puntuarProducto($busqueda, $producto);

            if ($puntaje > 0) {
                $puntuados[] = ['producto' => $producto, 'puntaje' => $puntaje];
            }
        }

        if ($puntuados === []) {
            return ['tipo' => 'ninguno'];
        }

        usort($puntuados, fn ($a, $b) => $b['puntaje'] <=> $a['puntaje']);

        $mejor = $puntuados[0]['puntaje'];
        $umbral = max(25, (int) round($mejor * 0.55));

        $candidatos = collect($puntuados)
            ->filter(fn ($item) => $item['puntaje'] >= $umbral)
            ->pluck('producto')
            ->values();

        if ($candidatos->count() === 1) {
            return ['tipo' => 'unico', 'producto' => $candidatos->first()];
        }

        if ($candidatos->count() > 1 && ($puntuados[0]['puntaje'] - $puntuados[1]['puntaje']) >= 15) {
            return ['tipo' => 'unico', 'producto' => $puntuados[0]['producto']];
        }

        return ['tipo' => 'ambiguo', 'productos' => $candidatos->take(5)];
    }

    private function puntuarProducto(string $busqueda, Producto $producto): int
    {
        $busqueda = $this->normalize($busqueda);
        $nombre = $this->normalize($producto->nombre);
        $slug = $this->normalize(str_replace('-', ' ', (string) $producto->slug));
        $sku = $this->normalize((string) $producto->sku);
        $marca = $this->normalize((string) $producto->marca);
        $modelo = $this->normalize((string) $producto->modelo);

        if ($sku !== '' && ($busqueda === $sku || str_contains($busqueda, $sku))) {
            return 100;
        }

        if ($nombre !== '' && ($busqueda === $nombre || str_contains($busqueda, $nombre) || str_contains($nombre, $busqueda))) {
            return 95;
        }

        if ($slug !== '' && ($busqueda === $slug || str_contains($busqueda, $slug) || str_contains($slug, $busqueda))) {
            return 85;
        }

        $puntaje = 0;

        if ($marca !== '' && str_contains($busqueda, $marca)) {
            $puntaje += 20;
        }

        if ($modelo !== '' && str_contains($busqueda, $modelo)) {
            $puntaje += 25;
        }

        $palabrasNombre = $this->palabrasSignificativas($nombre);
        $palabrasBusqueda = $this->palabrasSignificativas($busqueda);

        if ($palabrasNombre === [] || $palabrasBusqueda === []) {
            return $puntaje;
        }

        $coincidencias = 0;

        foreach ($palabrasBusqueda as $palabra) {
            foreach ($palabrasNombre as $nombrePalabra) {
                if ($palabra === $nombrePalabra || str_contains($nombrePalabra, $palabra) || str_contains($palabra, $nombrePalabra)) {
                    $coincidencias++;
                    break;
                }
            }
        }

        $puntaje += (int) round(($coincidencias / count($palabrasBusqueda)) * 70);

        return $puntaje;
    }

  /**
     * @return list<string>
     */
    private function palabrasSignificativas(string $texto): array
    {
        $palabras = preg_split('/\s+/', $texto) ?: [];

        return array_values(array_filter($palabras, function (string $palabra) {
            if (strlen($palabra) < 2) {
                return false;
            }

            return ! in_array($palabra, self::STOP_WORDS, true);
        }));
    }

    private function respuestaStock(Producto $producto): string
    {
        if ((int) $producto->stock <= 0) {
            return "📦 {$producto->nombre} no tiene stock disponible por ahora.";
        }

        return "📦 Hay {$producto->stock} unidad(es) de {$producto->nombre}.";
    }

    private function resumenProducto(Producto $producto): string
    {
        return "{$producto->nombre}\n\n"
            . '💲 Precio: S/. ' . number_format((float) $producto->precio, 2) . "\n"
            . "📦 Stock: {$producto->stock}\n"
            . '🔖 SKU: ' . ($producto->sku ?: 'N/D');
    }

    private function listarProductos(): string
    {
        $productos = Producto::query()
            ->where('estado', true)
            ->orderBy('nombre')
            ->limit(12)
            ->get(['nombre', 'sku']);

        if ($productos->isEmpty()) {
            return 'No hay productos disponibles en este momento.';
        }

        $lista = $productos
            ->map(fn (Producto $p) => '• ' . $p->nombre . ($p->sku ? " ({$p->sku})" : ''))
            ->implode("\n");

        return "Estos son algunos productos del catálogo:\n\n{$lista}\n\n"
            . 'Pregunta por uno, por ejemplo: *precio nike air max*';
    }

    private function formatearSugerencias($productos): string
    {
        return $productos
            ->map(fn (Producto $p) => '• ' . $p->nombre . ($p->sku ? " — {$p->sku}" : ''))
            ->implode("\n");
    }

    private function mensajeAyuda(): string
    {
        return "Esto es lo que puedo hacer:\n\n"
            . "• Saludar: hola, buenos días\n"
            . "• Precio: precio de [producto], cuánto cuesta [producto]\n"
            . "• Stock: stock de [producto], hay [producto]\n"
            . "• Descripción: descripción de [producto]\n"
            . "• Resumen: escribe el nombre o parte del producto\n"
            . "• Catálogo: productos, lista, catálogo\n"
            . "• Ayuda: ayuda, comandos\n\n"
            . "No necesitas el nombre completo; con palabras clave suele bastar.\n"
            . "Ejemplo: *stock macbook air* o *precio logitech mx master*";
    }

    private function mensajeNoEntendido(): string
    {
        return "No entendí tu mensaje. 🤔\n\n"
            . "Solo puedo ayudarte con consultas de productos.\n"
            . "Escribe *ayuda* para ver ejemplos o *productos* para ver el catálogo.";
    }
}
