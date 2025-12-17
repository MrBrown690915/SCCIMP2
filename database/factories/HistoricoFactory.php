<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Historico>
 */
class HistoricoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tipo' =>$this->faker->randomElement(['ASIGNACION', 'VENTA','IMPRESION','COMPRA']),
            'descripcion' => $this->faker->sentence(),
            'monto' => $this->faker->numberBetween(100, 1000),
            'fecha' => $this->faker->dateTimeBetween($startDate = '-1 years', $endDate = 'now'),
            'local_id' => $this->faker->numberBetween(1, 6),
        ];
    }
}
