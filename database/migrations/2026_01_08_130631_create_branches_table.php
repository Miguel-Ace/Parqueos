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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('sucursal_branches');
            $table->unsignedBigInteger('id_provincia_branches');
            $table->unsignedBigInteger('id_canton_branches');
            $table->unsignedBigInteger('id_distrito_branches');
            $table->string('barrio_branches');
            $table->text('direccion_branches');
            $table->string('telefono_branches');
            $table->timestamps();

            $table->foreign('id_provincia_branches')->references('id')->on('provinces');
            $table->foreign('id_canton_branches')->references('id')->on('cantons');
            $table->foreign('id_distrito_branches')->references('id')->on('districts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
