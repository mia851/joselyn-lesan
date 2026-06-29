<?php

namespace Database\Seeders;

use App\Models\Cupon;
use Illuminate\Database\Seeder;

class CuponSeeder extends Seeder
{
    public function run(): void
    {
        Cupon::updateOrCreate(['codigo' => 'BIENVENIDA10'], [
            'tipo' => 'porcentaje', 'valor' => 10, 'minimo_compra' => 0,
            'usos_max' => null, 'activo' => true,
        ]);

        Cupon::updateOrCreate(['codigo' => 'JOSELYN20'], [
            'tipo' => 'porcentaje', 'valor' => 20, 'minimo_compra' => 200,
            'usos_max' => 100, 'activo' => true,
        ]);

        Cupon::updateOrCreate(['codigo' => 'ENVIOGRATIS'], [
            'tipo' => 'monto', 'valor' => 10, 'minimo_compra' => 150,
            'usos_max' => null, 'activo' => true,
        ]);
    }
}
