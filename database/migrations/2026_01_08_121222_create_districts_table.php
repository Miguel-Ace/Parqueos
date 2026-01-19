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
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('distrito_districts');
            $table->unsignedBigInteger('id_canton_districts');
            $table->unsignedBigInteger('id_provincia_districts');
            $table->timestamps();

            $table->foreign('id_canton_districts')->references('id')->on('cantons');
            $table->foreign('id_provincia_districts')->references('id')->on('cantons');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('districts');
    }
};
