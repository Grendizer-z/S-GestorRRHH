<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contract_type'   => 'fijo',
            'start_date'      => '2023-01-01',
            'end_date'        => '2023-12-31',
            'position'        => 'Developer',
            'salary'          => 2000,
            'status'          => 'activado',
            'collaborator_id' => \App\Models\Collaborator::factory(), // Crea uno si no se pasa el ID
        ];
    }
}
