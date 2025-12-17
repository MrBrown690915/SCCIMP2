<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Medida;

class MedidaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cargar el contenido del archivo productos.json
        $json = file_get_contents(database_path('medidas.json'));
        $medidas = json_decode($json, true); // Decodifica el JSON a un array

        // Insertar cada producto en la tabla productos
        foreach ($medidas as $producto) {
            Medida::create($producto); // Asumiendo que estás usando un modelo Product
        }
    }
}
