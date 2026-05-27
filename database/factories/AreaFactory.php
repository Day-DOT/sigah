<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AreaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Urgencias',
                'Laboratorio',
                'Farmacia',
                'Rayos X'
            ]),

            'descripcion' => fake()->sentence(),

            'estado' => 'Activo',

            'piso' => rand(1,5),
        ];
    }
}