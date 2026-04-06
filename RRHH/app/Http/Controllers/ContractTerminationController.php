<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contract;
use App\Models\ContractTermination;
use Illuminate\Support\Facades\DB;

class ContractTerminationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Contract $contract)
{
    // 1. Validar estado actual del contrato
    if ($contract->status !== 'activado') {
        return redirect()->back()
            ->withErrors(['status' => 'El contrato no se puede terminar porque ya está finalizado o inactivo.'])
            ->withInput();
    }

    // 2. Validación de datos
    $datos = $request->validate([
        'termination_date' => 'required|date',
        'reason'           => 'required|string',
        'new_status'       => 'required|in:finalizado,terminacion anticipada'
    ]);

    // 3. Persistencia
    DB::transaction(function () use ($contract, $datos) {
        \App\Models\ContractTermination::create([
            'contract_id'      => $contract->id,
            'termination_date' => $datos['termination_date'],
            'reason'           => $datos['reason'],
        ]);

        $contract->update(['status' => $datos['new_status']]);
    });

    return redirect()->back()->with('success', 'Contrato terminado con éxito');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
