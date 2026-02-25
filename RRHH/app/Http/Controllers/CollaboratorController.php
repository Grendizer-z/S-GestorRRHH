<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collaborator;
use Illuminate\Support\Facades\Validator;

class CollaboratorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $collaborator=Collaborator::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator=Validator::make($request->all(), [
            'first_name'=>'required',
            'last_name'=>'required',
            'document_type'=>'required',
            'document_number'=>'required|unique:collaborators,document_number',
            'birth_date'=>'required',
            'email'=>'required|email',
            'phone_number'=>'required',
            'adress'=>'required'
        ]);
        if($validator->fails()){
            return redirect()->route('welcome');
        }
        Collaborator::create($validator->validated());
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
    public function update(Request $request, Collaborator $collaborator)
    {
        $validator=Validator::make($request->all(), [
            'first_name'=>'required',
            'last_name'=>'required',
            'document_type'=>'required',
            'document_number'=>'required|unique:collaborators,document_number',
            'birth_date'=>'required',
            'email'=>'required|email',
            'phone_number'=>'required',
            'adress'=>'required'
        ]);
        if($validator->fails()){
            return redirect()->route('welcome');
        }
        $collaborator->update($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Collaborator $collaborator)
    {
        $collaborator->delete();
        return response()->noContent();
    }
}
