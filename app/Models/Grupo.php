<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'grupos';

    public $timestamps = false;

    protected $fillable = [
        'grupo',
        'esta_activo', // ← AGREGAR para soft delete
    ];

    // Relaciones
    public function peticionesReserva()
    {
        return $this->hasMany(PeticionReserva::class, 'grupo_id');
    }


    // Por defecto activo
    protected $attributes = [
        'esta_activo' => true,
    ];

}
