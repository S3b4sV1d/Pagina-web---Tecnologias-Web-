<?php

namespace Tests\Feature;

use App\Mail\VoucherMail;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VoucherEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_voucher_only_once_per_order(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $venta = Venta::create([
            'user_id' => $user->id,
            'fecha_venta' => now(),
            'total' => 150,
            'estado' => Venta::ESTADO_PAGADO,
            'metodo_pago' => 'Tarjeta',
            'direccion_id' => null,
            'costo_envio' => 0,
        ]);

        $firstResponse = $this->actingAs($user)->post("/pedidos/{$venta->id}/boleta/enviar");
        $firstResponse->assertOk();
        $firstResponse->assertJsonPath('success', true);

        Mail::assertSent(VoucherMail::class, function ($mail) use ($venta) {
            return $mail->hasTo($venta->user->email) && $mail->venta->id === $venta->id;
        });

        $secondResponse = $this->actingAs($user)->post("/pedidos/{$venta->id}/boleta/enviar");
        $secondResponse->assertOk();
        $secondResponse->assertJsonPath('already_sent', true);

        Mail::assertSentCount(1);
    }
}
