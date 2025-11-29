<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_entrenamientos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('tokens_requeridos');
            $table->integer('duracion_minutos');
            $table->decimal('multiplicador', 8, 2);   
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_entrenamientos');
    }
};
