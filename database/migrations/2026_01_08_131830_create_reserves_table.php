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
        Schema::create('reserves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuario_reserves');
            $table->unsignedBigInteger('id_sucursal_reserves');
            $table->unsignedBigInteger('id_parqueo_reserves');
            $table->unsignedBigInteger('id_vehiculo_reserves');
            $table->dateTime('fecha_hora_inicia_reserves');
            $table->dateTime('fecha_hora_final_reserves');
            $table->unsignedBigInteger('id_size_reserves');
            $table->dateTime('fecha_hora_entrada_reserves')->nullable();
            $table->dateTime('fecha_hora_salida_reserves')->nullable();
            $table->string('observaciones_reserves')->nullable();
            $table->string('espacio_reservado_reserves')->nullable();
            $table->boolean('activo_reserves')->default(true);
            $table->timestamps();

            $table->foreign('id_usuario_reserves')->references('id')->on('users');
            $table->foreign('id_sucursal_reserves')->references('id')->on('branches');
            $table->foreign('id_parqueo_reserves')->references('id')->on('parkings');
            $table->foreign('id_vehiculo_reserves')->references('id')->on('vehicles');
            $table->foreign('id_size_reserves')->references('id')->on('sizes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserves');
    }
};
