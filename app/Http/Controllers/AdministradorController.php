<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(Administrador::with(['user.persona'])->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    //crear nuevo administrador
    public function store(Request $request)
    {
        //
        $user = $request->user(); // usuario logueado

        // Verificar rol
        if ($user->role !== 'superadmin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }


        $validated = $request->validate([
            //Datos de Persona
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'carnet_identidad' => 'required|string|max:20|unique:personas',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|in:MASCULINO,FEMENINO',
            'direccion' => 'required|string|max:150',
            //'correo' => 'required|string|email|max:100|unique:personas',
            'num_ref' => 'required|string|max:20',

            //Datos de Usuario
            'email' => 'required|email|unique:users,email|unique:personas,correo',
            'password' => 'required|string|min:6',

            //Datos de Administrador
            'codigo_administrador' => 'required|string|max:10|unique:administradors',

        ]);

        DB::beginTransaction();

        try {

            //Crear persona
            $persona = Persona::create([
                'nombre' => $validated['nombre'],
                'apellido' => $validated['apellido'],
                'carnet_identidad' => $validated['carnet_identidad'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'sexo' => $validated['sexo'],
                'direccion' => $validated['direccion'],
                'correo' => $validated['email'],
                'num_ref' => $validated['num_ref'],
            ]);

            //crear usuario
            $user = User::create([
                'persona_id' => $persona->id,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'admin',
            ]);

            //Crear administrador
            $admin = Administrador::create([
                'codigo_administrador' => $validated['codigo_administrador'],
                'user_id' => $user->id,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Administrador creado correctamente',
                'admin' => $admin,
                'user' => $user,
                'persona' => $persona,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al crear administrador', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    //Mostrar administrador
    public function show(string $id)
    {
        //
        $admin = Administrador::with(['user.persona'])->find($id);
        return $admin ? response()->json($admin) : response()->json(['message' => 'No encontrado'], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $admin = Administrador::with('user.persona')->find($id);

        if (!$admin) {
            return response()->json(['message' => 'No escontrado'], 404);
        }

        try {
            DB::beginTransaction();




            $admin->update($request->only(['codigo_administrador']));

            $admin->user->persona->update($request->only([
                'carnet_identidad',
                'nombre',
                'apellido',
                'fecha_nacimiento',
                'sexo',
                'direccion',
                'correo',
                'num_ref'
            ]));

            $admin->user->update($request->only(['email']));

            DB::commit();

            return response()->json(['message' => 'Actualizado correctamente']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al actualizar administrador', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $admin = Administrador::find($id);

        if (!$admin) {
            return response()->json(['message' => 'No encontrado'], 404);
        }

        try {

            DB::beginTransaction();

            $admin->user->delete();
            $admin->delete();

            DB::commit();

            return response()->json(['message' => 'Eliminado correctamente']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al eliminar administrador', 'error' => $e->getMessage()], 500);
        }
    }
}
