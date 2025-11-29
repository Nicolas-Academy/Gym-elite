<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('reservas')->insert([
            ['cliente_id'=>1,'entrenador_id'=>1,'tipo_entrenamiento_id'=>1,'fecha'=>'2025-11-28'],
            ['cliente_id'=>2,'entrenador_id'=>2,'tipo_entrenamiento_id'=>2,'fecha'=>'2025-11-29'],
        ]);
    }
}
