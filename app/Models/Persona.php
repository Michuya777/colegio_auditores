<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    //
    protected $fillable = [
        'carnet_identidad',
        'nombre',
        'apellido',
        'fecha_nacimiento',
        'sexo',
        'direccion',
        'correo',
        'num_ref',
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function administrador(){
        return $this->hasOne(Administrador::class);
    }

    public function asistente(){
        return $this->hasOne(Asistente::class);
    }

    public function afiliado(){
        return $this->hasOne(Afiliado::class);
    }

}

