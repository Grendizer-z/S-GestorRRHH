<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Contract;
use App\Models\Collaborator;

class ContractExtensionsTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_a_user_can_create_a_contract_extension_of_type_time(): void
    {
        //$this->withoutExceptionHandling();
        // 1. Precondiciones
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $user = User::factory()->create()->assignRole($adminRole);
        $collaborator = Collaborator::factory()->create();

        // El contrato debe ser 'fijo' o 'prestacion de servicios'
        $contract = Contract::factory()->create([
            'collaborator_id' => $collaborator->id,
            'contract_type'   => 'fijo',
            'end_date'        => '2023-12-31'
        ]);

        $this->actingAs($user);

        // 2. Datos de la prórroga (Input)
        $extensionData = [
            'extension_type' => 'tiempo',
            'new_end_date'   => '2024-06-30',
            'additional_value' => null,
            'description'    => 'Prórroga de 6 meses por excelente desempeño',
        ];

        // 3. Ejecución: POST a la ruta anidada /contracts/{contract}/extensions
        // Ajusta el nombre de la ruta según tu archivo web.php
        $response = $this->post(route('contracts.extensions.store', $contract), $extensionData);

        // 4. Resultados esperados
        $response->assertStatus(302); // O 201/302 según tu controlador

        $this->assertDatabaseHas('contract_extensions', [
            'contract_id'   => $contract->id,
            'extension_type' => 'tiempo',
            'new_end_date'   => '2024-06-30',
            'description'    => 'Prórroga de 6 meses por excelente desempeño'
        ]);
    }

    public function test_contract_end_date_updates_after_time_extension(): void
    {
        // 1. Arrange: Contrato con fecha inicial
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $user = User::factory()->create()->assignRole($adminRole);
        $contract = Contract::factory()->create([
            'contract_type' => 'fijo',
            'end_date'      => '2023-12-31'
        ]);

        $this->actingAs($user);

        $newDate = '2024-06-30';
        $extensionData = [
            'extension_type' => 'tiempo',
            'new_end_date'   => $newDate,
            'description'    => 'Extensión de prueba para validar actualización'
        ];

        // 2. Act: Llamada al store
        $response = $this->post(route('contracts.extensions.store', $contract), $extensionData);

        // 3. Assert: Verificar redirección y base de datos
        $response->assertStatus(302);

        // Verificamos que el contrato en DB ahora tenga la nueva fecha
        // Cambia la línea 84 por:
        $this->assertEquals($newDate, $contract->fresh()->end_date);
    }

    public function test_cannot_create_extension_for_non_active_contract(): void
    {
        // 1. Arrange
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $user = User::factory()->create()->assignRole($adminRole);
        
        // Creamos un contrato con estado 'finalizado'
        $contract = Contract::factory()->create([
            'contract_type' => 'fijo',
            'status'        => 'finalizado', 
            'end_date'      => '2023-12-31'
        ]);

        $this->actingAs($user);

        $extensionData = [
            'extension_type' => 'tiempo',
            'new_end_date'   => '2024-06-30',
            'description'    => 'Intento de prórroga en contrato finalizado',
        ];

        // 2. Act
        $response = $this->post(route('contracts.extensions.store', $contract), $extensionData);

        // 3. Assert
        // Verificamos que redirige de vuelta con errores en la sesión
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['error']);

        // Verificamos que NO se creó el registro en la base de datos
        $this->assertDatabaseMissing('contract_extensions', [
            'contract_id' => $contract->id,
            'description' => 'Intento de prórroga en contrato finalizado'
        ]);
    }
}
