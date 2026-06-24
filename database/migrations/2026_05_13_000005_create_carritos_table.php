<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Tabla para persistir el carrito de compras en la BD.
     * Permite que el usuario recupere su carrito al iniciar sesión en otro dispositivo.
     */
    public function up(): void
    {
        Schema::create('carritos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->integer('cantidad')->default(1);
            // Precio capturado en el momento en que el producto fue añadido al carrito
            $table->decimal('precio_unitario', 10, 2);
            $table->timestamps();

            // Un usuario no puede tener el mismo producto duplicado en su carrito
            $table->unique(['user_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carritos');
    }
};
