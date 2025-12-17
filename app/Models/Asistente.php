<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistente extends Model
{
    //
    protected $fillable = [
        'codigo_asistente',
        'estado',
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function administrador(){
        return $this->belongsTo(Administrador::class);
    }

    public function afiliados(){
        return $this->hasMany(Afiliado::class);
    }

    public function aportes(){
        return $this->hasMany(Aporte::class);
    }

}
