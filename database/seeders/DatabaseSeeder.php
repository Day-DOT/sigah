<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Area;
use App\Models\Puesto;
use App\Models\Permiso;
use App\Models\Empleado;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    Area::factory(5)->create();

    Puesto::factory(5)->create();

    Permiso::factory(5)->create();

    Empleado::factory(20)->create();

    $empleados = Empleado::all();

    $permisos = Permiso::all();

    $areas = Area::all();

    foreach ($empleados as $empleado) {

        $empleado->permisos()->attach(
            $permisos->random(rand(1,3))->pluck('id')
        );
    }

    foreach ($areas as $area) {

        $area->permisos()->attach(
            $permisos->random(rand(1,3))->pluck('id')
        );
    }
}
}