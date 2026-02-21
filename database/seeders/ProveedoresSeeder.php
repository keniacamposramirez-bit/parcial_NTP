<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ProveedoresSeeder extends Seeder
{
   
    public function run(): void
    {
         DB::table('proveedores')->insert([
            [
                'nombre' => 'Distribuidora Global S.A.',
                'contacto' => 'Juan Pérez',
                'telefono' => '1234-5678',
                'email' => 'ventas@global.com',
                'direccion' => 'Zona Industrial, San Salvador',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Importaciones del Pacífico',
                'contacto' => 'María López',
                'telefono' => '8765-4321',
                'email' => 'info@pacifico.com',
                'direccion' => 'Colonia Escalón, San Salvador',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Proveedores Locales S.A. de C.V.',
                'contacto' => 'Carlos Martínez',
                'telefono' => '2468-1357',
                'email' => 'contacto@locales.com',
                'direccion' => 'Santa Tecla, La Libertad',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
    
}
