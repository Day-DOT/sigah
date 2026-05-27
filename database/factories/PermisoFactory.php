<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PermisoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => fake()->unique()->randomNumber(),
            'fecha_inicio' => fake()->word(),
            'fecha_fin' => fake()->word(),  

        ];
    }
}