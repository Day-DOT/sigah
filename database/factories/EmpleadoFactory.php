<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmpleadoFactory extends Factory
{
    public function definition(): array
    {
        return [

            'nom_empleado' => fake()->unique()->numerify('EMP###'),

            'nombre' => fake()->name(),

            'departamento' => fake()->randomElement([
                'Urgencias',
                'Laboratorio',
                'Farmacia',
                'Hospitalarios'
            ]),

            'puesto_id' => rand(1, 5),

            'area_id' => rand(1, 5),

            'estado' => 'Activo',

            'rfid' => true,

            'ad' => true,

            'bio' => true,
        ];
    }
}