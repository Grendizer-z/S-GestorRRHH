<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contract;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContractExtensions>
 */
class ContractExtensionsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Relación con el contrato
            'contract_id'     => Contract::factory(),

            // Tipo de prórroga (puedes alternar entre tiempo, valor o ambos)
            'extension_type'   => $this->faker->randomElement(['tiempo', 'valor', 'mixto']),

            // Fecha de finalización (posterior a la actual)
            'new_end_date'     => $this->faker->dateTimeBetween('+6 months', '+1 year')->format('Y-m-d'),

            // Valor adicional (opcional, nulo por defecto si es solo tiempo)
            'additional_value' => $this->faker->optional()->randomFloat(2, 100000, 1000000),

            'description'      => $this->faker->sentence(10),

            'created_at'       => now(),
            'updated_at'       => now(),
        ];
    }

    public function onlyTime(): self
    {
        return $this->state(fn (array $attributes) => [
            'extension_type'   => 'tiempo',
            'additional_value' => null,
        ]);
    }
}
