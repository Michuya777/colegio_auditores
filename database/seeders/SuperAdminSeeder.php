<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;
use App\Models\Persona;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Crear la persona
        $persona = Persona::create([
            'carnet_identidad' => '00000000',
            'nombre' => 'Super',
            'apellido' => 'Administrador',
            'fecha_nacimiento' => '1990-01-01',
            'sexo' => 'MASCULINO',
            'direccion' => 'S/N',
            'correo' => 'superadmin@system.com',
            'num_ref' => '00000000',
        ]);

        // Crear el usuario superadmin
        User::create([
            'persona_id' => $persona->id,
            'name' => 'Super Admin',
            'email' => 'superadmin@system.com',
            'password' => '12345678',
            'role' => 'superadmin',
        ]);
    }
}
