<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // Reemplazar el boolean de estado por un string/enum con estados reales
            $table->dropColumn('estado');
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->enum('estado', ['pendiente', 'pagado', 'enviado', 'completado', 'cancelado'])
                  ->default('pendiente')
                  ->after('total');

            // Dirección de envío (nullable por si el pedido es en tienda o el usuario no guardó una)
            $table->foreignId('direccion_id')
                  ->nullable()
                  ->constrained('direcciones')
                  ->nullOnDelete()
                  ->after('estado');

            // Costo de envío registrado en el momento de la compra
            $table->decimal('costo_envio', 8, 2)->default(0)->after('direccion_id');
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('direccion_id');
            $table->dropColumn(['estado', 'costo_envio']);
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->boolean('estado')->default(false);
        });
    }
};
