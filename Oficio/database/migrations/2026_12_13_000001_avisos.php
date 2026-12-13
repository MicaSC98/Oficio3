//Modifica la tabla de solicitudes para agregar el sistema de notificaciones. 

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('solicitudes', function (Blueprint $table) {
            // Los pedidos anteriores a esta actualización ya se consideran vistos.
            $table->boolean('aviso_leido')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes', function (Blueprint $table) {
            $table->dropColumn('aviso_leido');
        });
    }
};
