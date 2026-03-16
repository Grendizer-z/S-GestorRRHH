<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contract;
use App\Models\ContractExtensions;

class ContractExtensionsController extends Controller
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
        // 1. Validar que el contrato permita prórrogas (Fijo o Prestación de Servicios)
        if ($contract->status !== 'activado' || !in_array($contract->contract_type, ['fijo', 'prestacion de servicios'])) {
            return back()->withErrors(['error' => 'Este tipo de contrato no admite prórrogas']);
        }

        // 2. Validar los datos de entrada
        $validated = $request->validate([
            'extension_type'   => 'required|in:tiempo,valor',
            'description'      => 'required|string',
            'new_end_date'     => 'nullable|required_if:extension_type,tiempo|date|after:' . ($contract->end_date ?? 'today'),
            'additional_value' => 'nullable|required_if:extension_type,valor|numeric|min:0',
        ]);

        $extension = $contract->contract_extensions()->create($validated);

        //$validated['contract_id']=$contract->id;

        // 3. Crear la prórroga asociada al contrato
        //$extension = ContractExtensions::create($validated);
        //$extension->contract_id = $contract->id; // Usamos el nombre exacto de tu migración
        //$extension->save();

        // 4. Opcional: Actualizar el contrato original si es de tipo tiempo
        if ($request->extension_type === 'tiempo') {
            $contract->update(['end_date' => $request->new_end_date]);
        }

        return redirect()
            ->route('contracts.extensions.show', [$contract, $extension]) // O la ruta que prefieras
            ->with('success', 'La prórroga ha sido registrada correctamente.');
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
