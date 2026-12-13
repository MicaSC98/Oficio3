//Agrega el campo de presentación personal a la tabla de usuarios.
//Evita que un cliente solicite repetidamente el mismo servicio cuando ya tiene una solicitud pendiente o aceptada.
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // SQLite impide duplicados incluso si llegan dos clics al mismo tiempo.
        // Una solicitud rechazada queda en el historial y permite volver a pedir.
        DB::statement("CREATE UNIQUE INDEX pedido_activo ON solicitudes(cliente_id, servicio_id)
                       WHERE estado IN ('pendiente', 'aceptada')");
        Schema::table('users', function (Blueprint $table) {
            $table->text('presentacion')->nullable();
        });
    }

    public function down(): void
    {
        DB::statement('DROP INDEX pedido_activo');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('presentacion');
        });
    }
};
