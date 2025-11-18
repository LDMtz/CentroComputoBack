<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //Insertamos manualmente los rooles preedefinidos
        DB::table('roles')->insert([
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Rol con acceso total al sistema',
                'esta_activo' => true,
            ],
            [
                'nombre' => 'Maestro',
                'descripcion' => 'Rol con acceso limitado para docentes',
                'esta_activo' => true,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {      
        // Primero se elimina las filas dependientes
        DB::table('usuarios')->whereIn('role_id', function($q){
            $q->select('id')->from('roles')
                ->whereIn('nombre', ['Administrador', 'Maestro']);
        })->delete();

        // Borrar los roles
        DB::table('roles')
            ->whereIn('nombre', ['Administrador', 'Maestro'])
            ->delete();
    }
};
