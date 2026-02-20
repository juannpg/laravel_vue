<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProyectosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('proyectos')->insert([
            [
                'nombre' => 'Proyecto Alpha',
                'fecha_creacion' => '2024-01-01',
                'descripcion' => 'Descripción del proyecto Alpha',
                'encargado' => 'Juan Pérez',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nombre' => 'Proyecto Beta',
                'fecha_creacion' => '2024-02-15',
                'descripcion' => 'Descripción del proyecto Beta',
                'encargado' => 'Ana García',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
