<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('dni', 20)->nullable()->after('email');
            $table->string('telefono', 20)->nullable()->after('dni');
            $table->date('fecha_nacimiento')->nullable()->after('telefono');
            $table->string('sexo', 20)->nullable()->after('fecha_nacimiento');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['dni', 'telefono', 'fecha_nacimiento', 'sexo']);
        });
    }
};
