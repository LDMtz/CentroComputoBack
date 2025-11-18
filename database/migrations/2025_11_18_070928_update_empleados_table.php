<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('empleados', function (Blueprint $table) {
            $table->string('nombre', 100)->change();
            $table->string('apellido_paterno', 50)->change();
            $table->string('apellido_materno', 50)->change();
            $table->string('telefono', 10)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('empleados', function (Blueprint $table) {
            $table->string('nombre', 255)->change();
            $table->string('apellido_paterno', 255)->change();
            $table->string('apellido_materno', 255)->change();
            $table->string('telefono', 15)->nullable()->change();
        });
    }
};
