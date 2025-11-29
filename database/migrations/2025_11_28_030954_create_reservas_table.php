<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            
          
            $table->foreignId('cliente_id')
                  ->constrained('clientes')
                  ->onDelete('cascade');
            
           
            $table->foreignId('entrenador_id')
                  ->constrained('entrenadores')
                  ->onDelete('cascade');
            
           
            $table->foreignId('tipo_entrenamiento_id')
                  ->constrained('tipos_entrenamientos')
                  ->onDelete('cascade');

            $table->date('fecha');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
