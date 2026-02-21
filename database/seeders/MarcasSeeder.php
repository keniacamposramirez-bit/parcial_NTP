<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarcasSeeder extends Seeder
{
    public function run(): void
    {
        
     DB::table('marcas')->insert([
            [
                'nombre' => 'Samsung',
                'descripcion' => 'Tecnología y electrodomésticos',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Nike',
                'descripcion' => 'Ropa y calzado deportivo',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Sony',
                'descripcion' => 'Electrónica y entretenimiento',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}