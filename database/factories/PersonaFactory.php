<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Persona>
 */
class PersonaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'razon_social' => fake()->randomElement(['Persona Natural','Persona Juridica','MYPIME','TCP']),
            'ci' => fake()->unique()->numberBetween(11111111111, 99999999999),
            'nombre' => fake()->name(),
            'direccion' => fake()->address(),
            'tipo' => fake()->randomElement(['Cliente','Proveedor']),
            'correo' => fake()->unique()->safeEmail(),
            'telefono' => fake()->phoneNumber(),
            'contrato' => fake()->unique()->numberBetween(111111, 999999),
        ];
    }
}
