<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Collaborator>
 */
class CollaboratorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name'      => $this->faker->firstName(),
            'last_name'       => $this->faker->lastName(),
            // Elegimos un valor aleatorio del ENUM que definiste
            'document_type'   => $this->faker->randomElement(['CC', 'CE', 'PPT']),
            // Generamos un número único para evitar errores de duplicidad
            'document_number' => $this->faker->unique()->numerify('##########'),
            'birth_date'      => $this->faker->date('Y-m-d', '-18 years'), // Mayor de 18
            'email'           => $this->faker->unique()->safeEmail(),
            'phone_number'    => $this->faker->phoneNumber(),
            'adress'          => $this->faker->address(), // Nota: tu tabla dice 'adress' con una 's'
        ];
    }
}
