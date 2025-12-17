<?php

namespace Database\Seeders;

use App\Models\Tarifa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = file_get_contents(database_path('tarifas.json'));
        $tarifas = json_decode($json, true); // Decodifica el JSON a un array

        foreach ($tarifas as $tarifa) {
            Tarifa::create($tarifa);
        }

    }
}
