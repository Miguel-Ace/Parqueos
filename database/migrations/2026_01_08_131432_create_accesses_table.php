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
        Schema::create('accesses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_control_acceso_accesses');
            $table->string('identificador_accesses');
            $table->unsignedBigInteger('id_usuario_accesses');
            $table->dateTime('fecha_hora_accesses');
            $table->timestamps();

            $table->foreign('id_control_acceso_accesses')->references('id')->on('access_controls');
            $table->foreign('id_usuario_accesses')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accesses');
    }
};
