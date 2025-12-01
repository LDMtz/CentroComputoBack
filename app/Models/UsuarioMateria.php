<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioMateria extends Model
{
    protected $table = 'usuario_materia';

    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'materia_id',
        'esta_activo',
    ];

    protected $casts = [
        'esta_activo' => 'boolean',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }
}
