<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PuestoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre_puesto' => fake()->word(),
        ];
    }
}