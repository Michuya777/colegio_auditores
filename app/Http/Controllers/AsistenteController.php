<?php

namespace App\Http\Controllers;

use App\Models\Asistente;
use Illuminate\Http\Request;

class AsistenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(Asistente::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'codigo_asistente' => 'required|string|max:10|unique:asistentes',
            'estado' => 'required|in:ACTIVO,INACTIVO,BAJA',
            'persona_id' => 'required|exists:personas,id',
            'administrador_id' => 'required|exists:administradors,id',
        ]);

        $asistente = Asistente::create($validated);
        return response()->json($asistente, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        //
        $asistente = Asistente::find($id);
        return $asistente ? response()->json($asistente) : response()->json(['message' => 'No encontrado'], 404);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        //
        $asistente = Asistente::find($id);
        if (!$asistente){
            return response()->json(['message' => 'No encontrado'], 404);
        }

        $asistente->update($request->all());
        return response()->json($asistente);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
        $asistente = Asistente::find($id);
        if (!$asistente){
            return response()->json(['message' => 'No encontrado'], 404);
        }

        $asistente->delete();
        return response()->json(['message' => 'Eliminado correctamente']);
    }
}
