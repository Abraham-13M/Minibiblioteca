<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('autors', function (Blueprint $table) {
            // Elimino las restricciones únicas individuales
            $table->dropUnique('autors_nombre_unique');
            $table->dropUnique('autors_apellidos_unique');

            // Ajusto los campos según la práctica
            $table->string('nombre', 100)->change();
            $table->string('apellidos', 150)->change();
            $table->string('nacionalidad', 60)->nullable()->change();
            $table->date('fecha_nacimiento')->nullable()->change();

            // Añado las fechas que utiliza Eloquent
            $table->timestamps();

            // Evito repetir el mismo nombre y apellidos
            $table->unique(['nombre', 'apellidos']);
        });
    }

    public function down(): void
    {
        Schema::table('autors', function (Blueprint $table) {
            $table->dropUnique(['nombre', 'apellidos']);
            $table->dropTimestamps();
        });
    }
};
