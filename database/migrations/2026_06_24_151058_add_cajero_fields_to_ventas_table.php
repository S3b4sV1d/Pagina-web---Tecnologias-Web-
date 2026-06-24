<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCajeroFieldsToVentasTable extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('tipo_cliente')->nullable()->after('metodo_pago');
            $table->string('documento_cliente')->nullable()->after('tipo_cliente');
            $table->string('nombre_cliente')->nullable()->after('documento_cliente');
            $table->string('correo_cliente')->nullable()->after('nombre_cliente');
            $table->string('telefono_cliente')->nullable()->after('correo_cliente');

            $table->decimal('subtotal', 10, 2)->default(0)->after('total');
            $table->decimal('igv', 10, 2)->default(0)->after('subtotal');

            $table->decimal('monto_recibido', 10, 2)->nullable()->after('igv');
            $table->decimal('vuelto', 10, 2)->nullable()->after('monto_recibido');
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_cliente',
                'documento_cliente',
                'nombre_cliente',
                'correo_cliente',
                'telefono_cliente',
                'subtotal',
                'igv',
                'monto_recibido',
                'vuelto'
            ]);
        });
    }
}