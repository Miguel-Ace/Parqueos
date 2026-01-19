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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuario_vehicle');
            $table->string('placa_vehicle')->nullable();
            $table->string('marca_vehicle')->nullable();
            $table->string('modelo_vehicle')->nullable();
            $table->string('color_vehicle')->nullable();
            $table->unsignedBigInteger('id_size_vehicle')->nullable();
            $table->string('datos_reloj_vehicle')->nullable();
            $table->string('card_no_vehicle')->nullable();
            $table->string('card_status_vehicle')->nullable();
            $table->string('card_type_vehicle')->nullable();
            $table->string('card_password_vehicle')->nullable();
            $table->string('recno_vehicle')->nullable();
            $table->boolean('principal_vehicle')->default(false);
            $table->timestamps();

            $table->foreign('id_usuario_vehicle')->references('id')->on('users');
            $table->foreign('id_size_vehicle')->references('id')->on('sizes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
