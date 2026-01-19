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
        Schema::create('authorizations', function (Blueprint $table) {
            $table->id();
            $table->integer('id_rol_permission');
            $table->unsignedBigInteger('id_user_permission')->nullable();
            $table->unsignedBigInteger('id_module_permission');
            $table->boolean('edit_permission')->default(0);
            $table->boolean('create_permission')->default(0);
            $table->boolean('all_permission')->default(0);
            $table->timestamps();

            $table->foreign('id_user_permission')->references('id')->on('users');
            $table->foreign('id_module_permission')->references('id')->on('modules');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authorizations');
    }
};
