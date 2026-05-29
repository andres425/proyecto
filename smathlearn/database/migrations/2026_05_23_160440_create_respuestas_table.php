<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('respuestas', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('ejercicio_id');
        $table->string('materia');
        $table->text('pregunta');
        $table->string('alumno');
        $table->text('solucion');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestas');
    }
};
