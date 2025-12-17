<?php

namespace App\Http\Controllers;

use App\Models\Aporte;
use Illuminate\Http\Request;

class AporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(Aporte::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'fecha_pago' => 'required|date',
            'fecha_desde' => 'required|date|max:10',
            'fecha_hasta' => 'required|date|max:10',
            'tipo_pago' => 'required|string|max:200',
            'cuotas' => 'required|integer|min:1',
            'aporte_solidario' => 'integer',
            'monto' => 'required|integer|min:0',
            'glosa' => 'nullable|string|max:200',
            'asistente_id' => 'required|exists:asistentes,id',
            'afiliado_id' => 'required| exists:afiliados,id',
        ]);

        $aporte = Aporte::created($validated);
        return response()->json($aporte, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        //
        $aporte = Aporte::find($id);
        return $aporte ? response()->json($aporte) : response()->json(['message' => 'No encontrado'], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        //
        $aporte = Aporte::find($id);
        if (!$aporte){
            return response()->json(['message' => 'No encontrado'], 404);
        }

        $aporte->update($request->all());
        return response()->json($aporte);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $aporte = Aporte::find($id);
        if (!$aporte){
            return response()->json(['message' => 'No encontrado'], 404);
        }

        $aporte->delete();
        return response()->json(['message' => 'Eliminado correctamente']);
    }
}
