<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Collaborator;
use App\Models\Contract;
use App\Models\User;
use Spatie\Permission\Models\Role;

class ContractTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_a_user_can_create_a_contract(): void
    {
        //$this->withoutExceptionHandling();
        // 1. Precondiciones
        //Role::create(['name' => 'admin']);
        $user = User::factory()->create()->assignRole('admin');
        $collaborator = Collaborator::factory()->create();
        
        $this->actingAs($user);

        // 2. Datos del contrato (Input)
        $contractData = [
            'contract_type' => 'fijo',
            'start_date'    => '2023-01-01',
            'end_date'      => '2023-12-31',
            'position'      => 'Desarrollador Backend',
            'salary'        => 2500000.50,
            'status'        => 'activado',
        ];

        // 3. Ejecución: POST a la ruta anidada /collaborators/{id}/contracts
        $response = $this->post(route('collaborators.contracts.store', $collaborator), $contractData);

        // 4. Resultados esperados
        $response->assertStatus(200); // O assertRedirect() si redireccionas tras guardar

        $this->assertDatabaseHas('contracts', [
            'collaborator_id' => $collaborator->id,
            'position'        => 'Desarrollador Backend',
            'contract_type'   => 'fijo'
        ]);
    }

    public function test_it_cannot_create_a_contract_for_a_non_existent_collaborator(): void
    {
        // 1. Precondiciones: Usuario autenticado
        //Role::create(['name' => 'admin']);
        $user = User::factory()->create()->assignRole('admin');
        $this->actingAs($user);

        // 2. Datos (el contenido no importa tanto porque fallará antes en la ruta)
        $contractData = [
            'contract_type' => 'fijo',
            'start_date'    => '2023-01-01',
            'position'      => 'QA',
            'salary'        => 1000,
            'status'        => 'activado',
        ];

        // 3. Ejecución: Usamos un ID que no exista (ej: 999)
        $response = $this->post('/collaborators/999/contracts', $contractData);

        // 4. Resultados: Debe fallar con 404
        $response->assertStatus(404);
    }

    public function test_contract_fields_validation(): void
    {
        //$this->withoutExceptionHandling();
        // 1. Preparación
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $user = User::factory()->create()->assignRole($adminRole);
        $collaborator = Collaborator::factory()->create();
        $this->actingAs($user);

        // 2. Ejecución con datos inválidos
        $invalidData = [
            'contract_type' => 'fijo',           // Campo válido
            'position'      => 'Developer',      // Campo válido
            'status'        => 'activado',       // Campo válido
            'start_date'    => 'no-es-fecha',    // INVÁLIDO
            'end_date'      => 'tampoco-fecha',  // INVÁLIDO
            'salary'        => 'letras'
        ];

        $response = $this->post(route('collaborators.contracts.store', $collaborator), $invalidData);

        // 3. Resultados: Verifica que hay errores de validación en esos campos
        $response->assertStatus(302); // Laravel suele redireccionar de vuelta con errores
        $response->assertSessionHasErrors(['start_date', 'end_date', 'salary']);
    }

    public function test_a_user_can_update_a_contract(): void
    {
        $this->withoutExceptionHandling();
        // 1. Precondiciones
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $user = User::factory()->create()->assignRole($adminRole);
        $collaborator = Collaborator::factory()->create();
    
        // Creamos un contrato previo para editarlo
        $contract = Contract::factory()->create([
            'collaborator_id' => $collaborator->id,
            'position'        => 'Old Position',
            'salary'          => 1000,
        ]);

        $this->actingAs($user);

        // 2. Datos actualizados
        $updatedData = [
            'contract_type' => 'prestacion de servicios',
            'start_date'    => '2024-01-01',
            'end_date'      => '2024-12-31',
            'position'      => 'Senior Developer',
            'salary'        => 5000.00,
            'status'        => 'activado',
        ];

        // 3. Ejecución (Ruta anidada: collaborator y contract)
        $response = $this->put(route('collaborators.contracts.update', [$collaborator, $contract]), $updatedData);

        // 4. Verificaciones
        $response->assertStatus(200); // O 302 si redireccionas

        $this->assertDatabaseHas('contracts', [
            'id'              => $contract->id,
            'position'        => 'Senior Developer',
            'salary'          => 5000.00,
            'contract_type'   => 'prestacion de servicios'
        ]);
    }

}
