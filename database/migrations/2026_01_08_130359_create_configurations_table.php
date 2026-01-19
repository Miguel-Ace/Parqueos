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
        Schema::create('configurations', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_empresa_configurations');
            $table->text('direccion_empresa_configurations');
            $table->string('telefono_empresa_configurations');
            $table->string('cedula_empresa_configurations');
            $table->string('usuario_mail_configurations');
            $table->string('password_mail_configurations');
            $table->string('puerto_mail_configurations');
            $table->string('servidor_mail_configurations');
            $table->integer('dias_reserva_configurations');
            $table->integer('minutos_vence_configurations');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configurations');
    }
};
