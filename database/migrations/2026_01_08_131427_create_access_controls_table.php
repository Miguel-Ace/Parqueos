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
        Schema::create('access_controls', function (Blueprint $table) {
            $table->id();
            $table->string('control_acceso_access_controls');
            $table->unsignedBigInteger('id_sucursal_access_controls');
            $table->unsignedBigInteger('id_parqueo_access_controls');
            $table->string('ip_access_controls');
            $table->string('usuario_access_controls');
            $table->string('clave_access_controls');
            $table->string('puerto_access_controls');
            $table->timestamps();

            $table->foreign('id_sucursal_access_controls')->references('id')->on('branches');
            $table->foreign('id_parqueo_access_controls')->references('id')->on('parkings');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_controls');
    }
};
