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
        /*
            GRUPOS de: 
            1-1 a 1-6
            2-1 a 2-6
            3-1 a 3-6
            4-1 a 4-4
            5-1 a 5-4
        */

        $grupos = [];

        foreach ([1 => 6, 2 => 6, 3 => 6, 4 => 4, 5 => 4] as $grado => $max) {
            foreach (range(1, $max) as $n) {
                $grupos[] = ['grupo' => "{$grado}-{$n}"];
            }
        }

        DB::table('grupos')->insert($grupos);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ([1 => 6, 2 => 6, 3 => 6, 4 => 4, 5 => 4] as $grado => $max) {
            DB::table('grupos')->whereIn(
                'grupo',
                array_map(fn($n) => "{$grado}-{$n}", range(1, $max))
            )->delete();
        }
    }
};
