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

    public function test_a_user_can_update_a_collaborator(){
        $role=Role::create(['name'=>'admin']);
        $user=User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);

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

        $collaborator=Collaborator::factory()->create();

        $responseUpdt=$this->post("/collaborator/update/".$collaborator->id, $collaboratorData);

        $responseUpdt->assertOk();

        $this->assertDatabaseHas('collaborators', [
            'id'=>$collaborator->id,
            'document_number' => '1192904893',
            'email'           => 'futbolalucard@gmail.com'
        ]);
    }

    public function test_a_user_can_delete_a_collaborator(){
        $role=Role::create(['name'=>'admin']);
        $user=User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);

        $collaborator=Collaborator::factory()->create();

        $responseDelete=$this->get("/collaborator/delete/".$collaborator->id);

        $responseDelete->assertStatus(204);

        $this->assertSoftDeleted('collaborators', [
            'id'=>$collaborator->id,
        ]);
    }

    public function test_a_user_can_not_create_two_collaborators_with_the_same_document_type()
    {
        //$this->withoutExceptionHandling();
        // 1. Precondiciones: Roles y Usuario
        $role = Role::create(['name' => 'admin']);
        $user = User::factory()->create();
        $user->assignRole($role);
        
        // Autenticamos al usuario
        $this->actingAs($user);

        // 2. Datos de entrada (Input)
        $collaborator1Data = [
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
        $response1 = $this->post('/collaborator/create', $collaborator1Data);

        // 4. Resultados esperados
        $response1->assertOk(); // Código 201 según tu caso de prueba
        
        $this->assertDatabaseHas('collaborators', [
            'document_number' => '1192904893',
            'email'           => 'futbolalucard@gmail.com'
        ]);

        $collaborator2Data = [
            'first_name'      => 'Carmen',
            'last_name'       => 'Ospino',
            'document_type'   => 'CC',
            'document_number' => '1192904893',
            'birth_date'      => '2002-09-17', // Formato estándar DB
            'email'           => 'carmen@gmail.com',
            'phone_number'    => '3224949829',
            'adress'          => 'calle-11#7-50',
        ];

        // 3. Ejecución: Petición POST a la ruta
        $response2 = $this->post('/collaborator/create', $collaborator2Data);

        // 4. Resultados esperados
        $response2->assertStatus(302); // Código 201 según tu caso de prueba
        
        $this->assertDatabaseMissing('collaborators', [
            'document_number' => '1192904893',
            'email'           => 'carmen@gmail.com'
        ]);
    }

    public function test_a_user_can_get_a_collaborators_list(){
        //Crear rol de admin
        $role=Role::create(['name'=>'admin']);
        //Registrar usuario falso
        $user=User::factory()->create();
        //Asignarle un rol al usuario
        $user->assignRole($role);
        //Autenticar usuario
        $this->actingAs($user);
        //Crear un colaborador falso
        Collaborator::factory()->count(1)->create();
        //Verificar que el resultado nos entrega una lista de colaboradores de un unico elemento
        $this->assertEquals(1, Collaborator::count());
        //Acceder al modulo de colaboradores
        $response=$this->get('/collaborator');
        //Verificar que el resultado nos entrega un estatus 200
        $response->assertOk();
    }
}

