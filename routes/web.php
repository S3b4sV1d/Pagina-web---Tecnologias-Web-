<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatBotController;

Route::post('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['es', 'en', 'fr', 'pt'])) {
        session()->put('locale', $locale);
    }
    return back();
})->name('lang.switch');

Route::post('/contacto/enviar', [ContactController::class, 'send'])
    ->name('contact.send');
Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->name('newsletter.store');
Route::view('/politica-privacidad', 'pages.privacy')->name('privacy');
Route::view('/eliminacion-datos', 'pages.data-deletion')->name('data.deletion');
Route::view('/terminos', 'pages.terms')->name('terms');


Route::get('/auth/facebook', [FacebookController::class, 'redirect'])
    ->name('facebook.redirect');

Route::get('/auth/facebook/callback', [FacebookController::class, 'callback'])
    ->name('facebook.callback');

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
Route::get('/acerca', [PageController::class, 'about'])->name('about');
Route::get('/integrantes', [PageController::class, 'integrantes'])->name('team');
//Route::view('/productos', 'pages.products')->name('products');
Route::get('/productos', [ProductoController::class, 'index'])->name('products');
Route::get('/api/productos', [ProductoController::class, 'api'])->name('api.productos');
Route::post('/chatbot', [ChatBotController::class, 'responder']);

//Route::get('/carrito/agregar/{id}', [CarritoController::class, 'agregar']);
Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])
    ->name('carrito.agregar')
    ->middleware('auth');
    
Route::get('/carrito/obtener', [CarritoController::class, 'obtener'])
    ->name('carrito.obtener');

Route::post('/carrito/sincronizar', [CarritoController::class, 'sincronizar'])
    ->name('carrito.sincronizar')
    ->middleware('auth');

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');
Route::get('/registro', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/registro', [RegisteredUserController::class, 'store']);
Route::get('/carrito', [PageController::class, 'carrito'])->name('cart');
Route::get('/pago', [PageController::class, 'pago'])->name('checkout');
Route::get('/confirmacion', [PageController::class, 'confirmacion'])->name('confirmation');

Route::get('/perfil', [PageController::class, 'perfil'])->name('profile');
Route::get('/historial-compras', [PageController::class, 'historial'])->name('history');

Route::patch('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])
    ->name('carrito.actualizar')
    ->middleware('auth');


Route::middleware('auth')->post('/api/user/update-profile', [ProfileController::class, 'updateProfile'])
    ->name('user.update-profile');
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::middleware(['auth'])->group(function () {
    Route::get('/admin-panel', [PageController::class, 'admin'])->name('admin.dashboard');
    Route::get('/carrito/agregar/{id}', [CarritoController::class, 'agregar']);
    Route::post('/checkout', [CheckoutController::class, 'procesar']);
    Route::post('/direcciones', [PageController::class, 'storeAddress'])->name('address.store');
    Route::put('/api/user/addresses/{id}', [PageController::class, 'updateAddress']);
    Route::get('/api/user/addresses', [PageController::class, 'getUserAddresses']);
    Route::delete('/api/user/addresses/{id}', [PageController::class, 'destroyAddress']);
    Route::get('/api/user/orders', [PageController::class, 'getUserOrders']);
    Route::post('/api/user/orders/{id}/cancel', [PageController::class, 'cancelOrder']);
    Route::get('/pedidos/{id}/boleta', [PageController::class, 'showInvoice'])->name('order.invoice');
    Route::post('/pedidos/{id}/boleta/enviar', [PageController::class, 'sendInvoice'])->name('order.invoice.send');
 
    // Admin API
    Route::get('/api/admin/stats', [AdminController::class, 'getStats']);
    Route::get('/api/admin/products', [AdminController::class, 'getProducts']);
    Route::get('/api/admin/products/{id}', [AdminController::class, 'getProduct']);
    Route::get('/api/admin/categories', [AdminController::class, 'getCategories']);
    Route::get('/api/admin/orders', [AdminController::class, 'getOrders']);
    Route::get('/api/admin/orders/{id}', [AdminController::class, 'getOrderDetails']);
    Route::post('/api/admin/add-product', [AdminController::class, 'addProduct']);
    Route::delete('/api/admin/products/{id}', [AdminController::class, 'deleteProduct']);
    Route::post('/api/admin/update-order-status', [AdminController::class, 'updateOrderStatus']);
});


/*Esta vaian es para el cajero */

use App\Http\Controllers\CajeroController;

Route::middleware(['auth'])->prefix('cajero')->group(function () {
    Route::get('/dashboard', [CajeroController::class, 'dashboard'])->name('cajero.dashboard');

    Route::get('/productos', [CajeroController::class, 'getProducts'])->name('cajero.productos');

    Route::post('/buscar-producto', [CajeroController::class, 'buscarProducto'])->name('cajero.buscarProducto');

    Route::post('/registrar-venta', [CajeroController::class, 'registrarVenta'])->name('cajero.registrarVenta');
});
Route::post('/buscar-codigo', [CajeroController::class, 'buscarPorCodigo'])
    ->name('cajero.buscarCodigo');