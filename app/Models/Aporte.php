<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aporte extends Model
{
    //
    protected $fillable = [
        'fecha_pago',
        'fecha_desde',
        'fecha_hasta',
        'tipo_pago',
        'cuotas',
        'aporte_solidario',
        'monto',
        'glosa',
    ];

    public function asistente(){
        return $this->belongsTo(Asistente::class);
    }

    public function afiliado(){
        return $this->belongsTo(Afiliado::class);
    }

}
