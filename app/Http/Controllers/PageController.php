<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Direccion;
use App\Models\Venta;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\VoucherMail;

class PageController extends Controller
{
    /**
     * Obtiene las direcciones activas del usuario autenticado.
     */
    public function getUserAddresses()
    {
        return response()->json(auth()->user()->direcciones()->where('activo', 1)->get());
    }

    /**
     * Obtiene el historial de pedidos del usuario autenticado con sus detalles.
     */
    public function getUserOrders()
    {
        $orders = auth()->user()->ventas()
            ->with('detalleVenta.producto')
            ->orderBy('fecha_venta', 'desc')
            ->get();

        return response()->json($orders->map(function ($order) {
            return [
                'id' => $order->id,
                'date' => $order->fecha_venta->format('Y-m-d'),
                'total' => $order->total,
                'status' => $order->estado,
                'items' => $order->detalleVenta->map(function ($item) {
                    return [
                        'name' => $item->producto->nombre ?? 'Producto eliminado',
                        'qty' => $item->cantidad,
                        'price' => $item->precio_unitario
                    ];
                })
            ];
        }));
    }

    /**
     * Cancela un pedido si su estado es 'pendiente' o 'pagado'.
     */
    public function cancelOrder($id)
    {
        $order = auth()->user()->ventas()->findOrFail($id);
        
        if (in_array($order->estado, ['pendiente', 'pagado'])) {
            $order->update(['estado' => 'cancelado']);
            return response()->json(['success' => true, 'message' => 'Pedido cancelado correctamente']);
        }
        
        return response()->json([
            'success' => false, 
            'message' => 'No se puede cancelar un pedido que ya ha sido ' . $order->estado
        ], 400);
    }

    /**
     * Actualiza el perfil del usuario, incluyendo el nombre, DNI, teléfono y avatar.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'dni' => 'nullable|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('name', 'dni', 'telefono');

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null
        ]);
    }

    /**
     * Muestra la boleta/factura detallada de un pedido específico.
     */
    public function showInvoice($id)
    {
        $venta = auth()->user()->ventas()
            ->with(['detalleVenta.producto', 'direccion'])
            ->findOrFail($id);

        return view('pages.boleta', compact('venta'));
    }

    /**
     * Envía por correo el comprobante de una venta.
     */
    public function sendInvoice($id)
    {
        $venta = auth()->user()->ventas()
            ->with(['detalleVenta.producto', 'direccion', 'user'])
            ->findOrFail($id);

        if ($venta->voucher_sent_at) {
            return response()->json([
                'success' => true,
                'already_sent' => true,
                'message' => 'El comprobante ya fue enviado anteriormente.'
            ]);
        }

        $user = auth()->user();
        $recipientEmail = $venta->user?->email ?? $user?->email;

        if (!$recipientEmail) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró un correo válido en tu perfil.'
            ], 400);
        }

        try {
            Mail::to($recipientEmail)->send(new VoucherMail($venta));
            $venta->update(['voucher_sent_at' => now()]);

            return response()->json([
                'success' => true,
                'already_sent' => false,
                'message' => 'Se envió el comprobante al correo de tu perfil.'
            ]);
        } catch (\Throwable $e) {
            \Log::error('Error enviando comprobante', [
                'venta_id' => $venta->id,
                'user_id' => $user->id,
                'email' => $recipientEmail,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'No se pudo enviar el comprobante. Revisa la configuración del correo.'
            ], 500);
        }
    }

    /**
     * Desactiva una dirección del usuario (borrado lógico).
     */
    public function destroyAddress($id)
    {
        $direccion = auth()->user()->direcciones()->find($id);
        
        if (!$direccion) {
            return response()->json(['success' => false, 'message' => 'Dirección no encontrada'], 404);
        }

        $direccion->update(['activo' => 0]);

        return response()->json(['success' => true]);
    }

    /**
     * Guarda una nueva dirección de envío para el usuario (máximo 3).
     */
    public function storeAddress(Request $request)
    {
        $request->validate([
            'nombre_direccion' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
        ]);

        $user = auth()->user();

        if ($user->direcciones()->where('activo', 1)->count() >= 3) {
            return response()->json([
                'success' => false, 
                'message' => 'Límite alcanzado: Solo puedes tener hasta 3 direcciones guardadas.'
            ], 400);
        }

        $esPrincipal = $user->direcciones()->count() === 0;

        $user->direcciones()->create([
            'nombre_direccion' => $request->nombre_direccion,
            'direccion' => $request->direccion,
            'ciudad' => $request->ciudad,
            'distrito' => $request->distrito ?? '',
            'codigo_postal' => $request->codigo_postal ?? '',
            'principal' => $esPrincipal ? 1 : 0
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Actualiza los datos de una dirección existente.
     */
    public function updateAddress(Request $request, $id)
    {
        $request->validate([
            'nombre_direccion' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
        ]);

        $address = auth()->user()->direcciones()->findOrFail($id);
        
        $address->update([
            'nombre_direccion' => $request->nombre_direccion,
            'direccion' => $request->direccion,
            'ciudad' => $request->ciudad,
            'distrito' => $request->distrito ?? '',
            'codigo_postal' => $request->codigo_postal ?? ''
        ]);

        return response()->json(['success' => true, 'message' => 'Dirección actualizada correctamente']);
    }

    /**
     * Muestra la página de inicio.
     */
    public function index()
    {
        return view('index');
    }

    /**
     * Muestra la página "Acerca de Nosotros".
     */
    public function about()
    {
        return view('pages.acercade');
    }

    /**
     * Muestra la vista de login.
     */
    public function login()
    {
        return view('pages.login');
    }

    /**
     * Muestra la vista de registro.
     */
    public function register()
    {
        return view('pages.registro');
    }

    /**
     * Muestra el catálogo de productos.
     */
    public function productos()
    {
        return view('pages.productos');
    }

    /**
     * Muestra el carrito de compras.
     */
    public function carrito()
    {
        return view('pages.carrito');
    }

    /**
     * Muestra la pasarela de pago (Checkout).
     */
    public function pago()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $direcciones = auth()->user()->direcciones()->where('activo', 1)->get();
        return view('pages.pago', compact('direcciones'));
    }

    /**
     * Muestra la página de confirmación de compra.
     */
    public function confirmacion()
    {
        return view('pages.confirmacion');
    }

    /**
     * Muestra el panel de administración.
     */
    public function admin()
    {
        return view('pages.admin-panel');
    }

    /**
     * Muestra el perfil del usuario.
     */
    public function perfil()
    {
        return view('pages.perfil');
    }

    /**
     * Muestra el historial completo de compras.
     */
    public function historial()
    {
        return view('pages.historial-compras');
    }

    /**
     * Muestra la página de integrantes del equipo.
     */
    public function integrantes()
    {
        return view('pages.integrantes');
    }
}
