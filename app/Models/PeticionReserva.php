<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeticionReserva extends Model
{
    protected $table = 'peticiones_reserva';

    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'materia_id',
        'aula_id',
        'tipo_reserva_id',
        'horario_id',
        'grupo_id',
        'estatus_peticiones_reserva_id',
        'fecha_peticion',
        'fecha_dia_reservada',
        'esta_activo',
    ];

    protected $casts = [
        'fecha_peticion' => 'date:Y-m-d',
        'fecha_dia_reservada' => 'date:Y-m-d',
        'esta_activo' => 'boolean',
    ];

    protected $hidden = [
        'usuario_id',
        'materia_id',
        'aula_id',
        'tipo_reserva_id',
        'horario_id',
        'grupo_id',
        'estatus_peticiones_reserva_id'
    ];

    //Relaciones
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function aula()
    {
        return $this->belongsTo(Aula::class, 'aula_id');
    }

    public function tipoReserva()
    {
        return $this->belongsTo(TipoReserva::class, 'tipo_reserva_id');
    }

    public function horario()
    {
        return $this->belongsTo(Horario::class, 'horario_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function estatus()
    {
        return $this->belongsTo(EstatusReserva::class, 'estatus_peticiones_reserva_id');
    }
}
