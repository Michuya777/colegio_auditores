<?php

namespace App\Http\Controllers;

use App\Models\Afiliado;
use Illuminate\Http\Request;

class AfiliadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(Afiliado::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'codigo_afiliado' => 'required|string|max:10|unique:afiliados',
            'fecha_titulo' => 'required|date',
            'fecha_inscripcion' => 'required|date',
            'universidad_egreso' => 'required|string|max:150',
            'institucion_trabajo' => 'required|string|max:150',
            'titulo_academico' => 'required|string|max:100',
            'estado' => 'required|in:ACTIVO,PASIVO,FALLECIDO,BAJA',
            'persona_id' => 'required|exists:personas,id',
            'asistente_id' => 'required|exists:asistentes,id',

        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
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
