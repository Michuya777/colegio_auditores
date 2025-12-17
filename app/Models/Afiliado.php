<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Afiliado extends Model
{
    //
    protected $fillable = [
        'codigo_afiliado',
        'fecha_titulo',
        'fecha_inscripcion',
        'universidad_egreso',
        'institucion_trabajo',
        'titulo_academico',
        'estado',
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function asistente(){
        return $this->belongsTo(Asistente::class);
    }

    public function aportes(){
        return $this->hasMany(Aporte::class);
    }

}
