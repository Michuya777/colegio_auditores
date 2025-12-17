<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(Persona::all(),200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'carnet_identidad' => 'required|string|max:10|unique:personas',
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|in:MASCULINO,FEMENINO',
            'direccion' => 'required|string',
            'correo' => 'required|string',
            'num_ref' => 'required|numeric',
        ]);

        $persona = Persona::create($validated);
        return response()->json($persona, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        //
        $persona = Persona::find($id);
        return $persona ? response()->json($persona) : response()->json(['message' => 'no encontrada'], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        //
        $persona = Persona::find($id);
        if (!$persona) {
            return response()->json(['message' => 'No encontrada'], 404);
        }

        $persona->update($request->all());
        return response()->json($persona);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
        $persona = Persona::find($id);
        if (!$persona) {
            return response()->json(['message' => 'No encontrada'], 404);
        }
        $persona->delete();
        return response()->json(['message' => 'Eliminada correctamente']);
    }
}
