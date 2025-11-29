<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposEntrenamientosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tipos_entrenamientos')->insert([
            ['nombre'=>'Cardio Intenso','tokens_requeridos'=>5,'duracion_minutos'=>30,'multiplicador'=>1.2],
            ['nombre'=>'Fuerza Total','tokens_requeridos'=>8,'duracion_minutos'=>45,'multiplicador'=>1.5],
        ]);
    }
}
