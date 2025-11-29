<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('clientes')->insert([
            ['nombre'=>'Juan Perez','correo'=>'juan@mail.com','edad'=>25,'telefono'=>'12345678'],
            ['nombre'=>'Maria Lopez','correo'=>'maria@mail.com','edad'=>30,'telefono'=>'87654321'],
        ]);
    }
}
