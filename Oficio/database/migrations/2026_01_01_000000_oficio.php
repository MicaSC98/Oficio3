// Crea las dos tablas principales de nuestra aplicación.
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // users ya viene con Laravel. Cada servicio pertenece a una cuenta.
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestador_id')->constrained('users');
            $table->string('titulo');
            $table->text('descripcion');
            $table->unsignedInteger('precio');
            $table->string('imagen');
        });

        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servicio_id')->constrained('servicios');
            $table->foreignId('cliente_id')->constrained('users');
            $table->text('mensaje');
            $table->enum('estado', ['pendiente', 'aceptada', 'rechazada'])->default('pendiente');
            $table->timestamp('fecha')->useCurrent();
        });
    }

    public function down(): void
    {
        // Primero eliminamos la tabla que depende de la otra.
        Schema::dropIfExists('solicitudes');
        Schema::dropIfExists('servicios');
    }
};
