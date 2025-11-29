<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EntrenadoresSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('entrenadores')->insert([
            ['nombre'=>'Carlos Gomez','especialidad'=>'Cardio','telefono'=>'11122233'],
            ['nombre'=>'Ana Ruiz','especialidad'=>'Fuerza','telefono'=>'44455566'],
        ]);
    }
}
