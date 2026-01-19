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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->dateTime('email_verified_at')->nullable();
            $table->string('password');
            $table->string('nombre_app')->nullable();
            $table->string('logo_app')->nullable();
            // $table->string('color')->nullable();
            $table->string('logo_user')->nullable();
            $table->string('cedula')->nullable();
            $table->string('apellido')->nullable();
            $table->unsignedBigInteger('id_tipo_cedula')->nullable();
            $table->string('departamento')->nullable();
            $table->dateTime('fecha_desactivacion')->nullable();
            $table->unsignedBigInteger('id_horario')->nullable();
            $table->boolean('sin_vencimiento')->default(false);
            $table->boolean('activo')->default(true);

            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_tipo_cedula')->references('id')->on('identification_types');
            $table->foreign('id_horario')->references('id')->on('schedules');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->dateTime('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
