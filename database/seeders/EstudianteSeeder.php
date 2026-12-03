<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Estudiante;

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        Estudiante::create([
            'nombre'   => 'Ana',
            'apellido' => 'Pérez',
            'email'    => 'ana.perez@example.com',
            'carrera'  => 'Diseño y Programación Web',
            'ciclo'    => 4,
            'telefono' => '999888777',
        ]);
    }
}