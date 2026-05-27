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
        Schema::create('permisos', function (Blueprint $table) {

            $table->id();

            $table->string('fecha_inicio');

            $table->text('fecha_fin')->nullable();

            

            $table->enum('estado', [
                'Activo',
                'Inactivo'
            ])->default('Activo');

            $table->enum('tiempo_permiso', [
                'permanente',
                'temporal'
            ])->default('permanente');

            $table->timestamps();

            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permisos');
    }
};