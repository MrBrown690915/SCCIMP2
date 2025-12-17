<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cargar el contenido del archivo productos.json
        $json = file_get_contents(database_path('productos.json'));
        $productos = json_decode($json, true); // Decodifica el JSON a un array

        // Insertar cada producto en la tabla productos
        foreach ($productos as $producto) {
            Producto::create($producto); // Asumiendo que estás usando un modelo Product
        }
    }
}
