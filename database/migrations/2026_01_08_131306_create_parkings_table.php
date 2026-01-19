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
        Schema::create('parkings', function (Blueprint $table) {
            $table->id();
            $table->string('parqueo_parkings');
            $table->string('identificador_parkings');
            $table->unsignedBigInteger('id_sucursal_parkings');
            $table->integer('lugares_grandes_parkings');
            $table->integer('lugares_peques_parkings');
            $table->integer('lugares_motos_parkings');
            $table->string('lugares_grandes_ocupados_parkings')->nullable();
            $table->string('lugares_peques_ocupados_parkings')->nullable();
            $table->string('lugares_motos_ocupados_parkings')->nullable();
            $table->boolean('numerados_parkings')->default(false);
            $table->timestamps();

            $table->foreign('id_sucursal_parkings')->references('id')->on('branches');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parkings');
    }
};
