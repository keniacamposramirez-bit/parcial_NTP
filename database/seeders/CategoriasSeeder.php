<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriasSeeder extends Seeder
{
  public function run(): void
    {
        DB::table('categorias')->insert([
            [
                'nombre' => 'Electrónica',
                'descripcion' => 'Productos electrónicos y gadgets',
                'color' => '#FF5733',
                'icono' => 'electronics',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Ropa',
                'descripcion' => 'Prendas de vestir y accesorios',
                'color' => '#33FF57',
                'icono' => 'clothing',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Hogar',
                'descripcion' => 'Artículos para el hogar',
                'color' => '#3357FF',
                'icono' => 'home',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
