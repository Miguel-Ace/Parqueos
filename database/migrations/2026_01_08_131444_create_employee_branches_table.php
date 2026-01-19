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
        Schema::create('employee_branches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuario_employee_branches');
            $table->unsignedBigInteger('id_sucursal_employee_branches');
            $table->timestamps();

            $table->foreign('id_usuario_employee_branches')->references('id')->on('users');
            $table->foreign('id_sucursal_employee_branches')->references('id')->on('branches');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_branches');
    }
};
