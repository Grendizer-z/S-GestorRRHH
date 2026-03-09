<?php

namespace App\Http\Controllers;

use App\Models\Collaborator;
use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Collaborator $collaborator)
    {
        $contracts=$collaborator->contracts();
        return view('contracts.index', compact('collaborator', 'contracts'));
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
    public function store(Request $request, Collaborator $collaborator)
    {
        $datos=$request->validate([
            'contract_type'=>'required',
            'start_date'=>'required|date',
            'end_date'=>'required|date',
            'position'=>'required',
            'salary'=>'required|numeric',
            'status'=>'required'
        ]);
        $datos['collaborator_id']=$collaborator->id;
        Contract::create($datos);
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
    public function update(Request $request, Collaborator $collaborator, Contract $contract)
    {
        $datos=$request->validate([
            'contract_type'=>'required',
            'start_date'=>'required|date',
            'end_date'=>'required|date',
            'position'=>'required',
            'salary'=>'required|numeric',
            'status'=>'required'
        ]);
        $datos['collaborator_id']=$collaborator->id;
        $contract->update($datos);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
