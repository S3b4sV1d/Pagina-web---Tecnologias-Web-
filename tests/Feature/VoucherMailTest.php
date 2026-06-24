<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoucherMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_renders_voucher_email_when_the_order_has_no_address(): void
    {
        $user = User::factory()->create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
        ]);

        $venta = Venta::create([
            'user_id' => $user->id,
            'fecha_venta' => now(),
            'total' => 100,
            'estado' => Venta::ESTADO_PENDIENTE,
            'metodo_pago' => 'Tarjeta',
            'direccion_id' => null,
            'costo_envio' => 0,
        ]);

        $html = view('emails.voucher', ['venta' => $venta])->render();

        $this->assertStringContainsString('Recojo en tienda', $html);
        $this->assertStringContainsString('Juan Pérez', $html);
    }
}
