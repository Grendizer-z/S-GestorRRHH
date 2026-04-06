<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Collaborator;
use App\Models\Contract;

class ContractTerminationTest extends TestCase
{
    public function test_a_user_can_terminate_a_contract_and_change_its_status(): void
    {
        $this->withoutExceptionHandling();
        $role = Role::firstOrCreate(['name' => 'admin']);
        $user = User::factory()->create()->assignRole($role);
        $this->actingAs($user);

        $collaborator = Collaborator::factory()->create();
        $contract = Contract::factory()->create([
            'collaborator_id' => $collaborator->id,
            'status' => 'activado'
        ]);

        $terminationData = [
            'termination_date' => now()->format('Y-m-d'),
            'reason'           => 'Terminación por mutuo acuerdo',
            'new_status'       => 'finalizado'
        ];

        $response = $this->post(route('contracts.termination.store', $contract), $terminationData);

        // 1. Ahora esperamos redirección (302) tras el éxito
        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contract_terminations', [
            'contract_id' => $contract->id,
            'reason'      => 'Terminación por mutuo acuerdo'
        ]);

        $this->assertDatabaseHas('contracts', [
            'id'     => $contract->id,
            'status' => 'finalizado'
        ]);
    }

    public function test_it_records_correct_termination_date_and_reason(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create()->assignRole('admin');
        $this->actingAs($user);

        $contract = Contract::factory()->create(['status' => 'activado']);

        $terminationDate = '2024-05-20';
        $terminationReason = 'Renuncia voluntaria';

        $data = [
            'termination_date' => $terminationDate,
            'reason'           => $terminationReason,
            'new_status'       => 'finalizado'
        ];

        $response = $this->post(route('contracts.termination.store', $contract), $data);

        // 2. Verificamos redirección y persistencia exacta
        $response->assertStatus(302);
        
        $this->assertDatabaseHas('contract_terminations', [
            'contract_id'      => $contract->id,
            'termination_date' => $terminationDate,
            'reason'           => $terminationReason,
        ]);
    }

    public function test_it_cannot_terminate_an_already_terminated_contract(): void
    {
        $user = User::factory()->create()->assignRole('admin');
        $this->actingAs($user);

        $contract = Contract::factory()->create(['status' => 'finalizado']);

        $data = [
            'termination_date' => now()->format('Y-m-d'),
            'reason'           => 'Intento de doble terminación',
            'new_status'       => 'finalizado'
        ];

        $response = $this->post(route('contracts.termination.store', $contract), $data);

        // 3. Verificamos que falla por validación de estado
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['status']);
    }
}
