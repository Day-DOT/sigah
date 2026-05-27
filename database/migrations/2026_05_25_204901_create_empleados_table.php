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
        Schema::create('empleados', function (Blueprint $table) {

            $table->id();

            $table->string('nom_empleado')->unique();

            $table->string('nombre');

            $table->string('departamento');

            
            $table->foreignId('puesto_id')
                  ->constrained('puestos')
                  ->onDelete('cascade');

            
            $table->foreignId('area_id')
                  ->constrained('areas')
                  ->onDelete('cascade');

            $table->enum('estado', [
                'Activo',
                'Inactivo'
            ])->default('Activo');

            $table->boolean('rfid')->default(false);

            $table->boolean('ad')->default(false);

            $table->boolean('bio')->default(false);

            $table->timestamps();

            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};