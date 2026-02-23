<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Collaborator;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollaboratorTest extends TestCase
{
    use RefreshDatabase; // Limpia la base de datos en cada test

    public function test_a_user_can_create_a_collaborator_with_valid_data()
    {
        //$this->withoutExceptionHandling();
        // 1. Precondiciones: Roles y Usuario
        $role = Role::create(['name' => 'admin']);
        $user = User::factory()->create();
        $user->assignRole($role);
        
        // Autenticamos al usuario
        $this->actingAs($user);

        // 2. Datos de entrada (Input)
        $collaboratorData = [
            'first_name'      => 'Carlos',
            'last_name'       => 'Ospino',
            'document_type'   => 'CC',
            'document_number' => '1192904893',
            'birth_date'      => '2001-01-29', // Formato estándar DB
            'email'           => 'futbolalucard@gmail.com',
            'phone_number'    => '3122305651',
            'adress'          => 'calle-11#7-50',
        ];

        // 3. Ejecución: Petición POST a la ruta
        $response = $this->post('/collaborator/create', $collaboratorData);

        // 4. Resultados esperados
        $response->assertOk(); // Código 201 según tu caso de prueba
        
        $this->assertDatabaseHas('collaborators', [
            'document_number' => '1192904893',
            'email'           => 'futbolalucard@gmail.com'
        ]);
    }
}

