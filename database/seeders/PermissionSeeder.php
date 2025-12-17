<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [
            //empresa
            'EMPRESA - MOSTRAR TABLA',
            //Locales
            'LOCALES - MOSTRAR TABLA',
            //roles
            'ROLES - MOSTRAR TABLA',
            'ROLES - ASIGNAR PERMISOS ',
            //usuarios
            'USUARIOS - MOSTRAR TABLA',
            //usuarios
            'MANTENIMIENTO - MOSTRAR TABLA',
            //clasificadores
            'CLASIFICADORES - MOSTRAR TABLA',
            //productos
            'PRODUCTOS - MOSTRAR TABLA',
            'PRODUCTOS - CREAR NUEVO',
            'PRODUCTOS - EDITAR PRODUCTO',
            //personas
            'PERSONAS - MOSTRAR TABLA',
            'PERSONAS - EDITAR PERSONA',
            //compras
            'COMPRAS - MOSTRAR TABLA',
            'COMPRAS - CREAR NUEVA',
            'COMPRAS - VER DETALLES',
            //INVENTARIOS
            'INVENTARIOS - MOSTRAR TABLA GENERAL',
            'INVENTARIOS - MOSTRAR TABLA LOCALES',
            'INVENTARIOS - NUEVA ASIGNACION',
            //ventas
            'VENTAS - MOSTRAR TABLA',
            'VENTAS - CREAR NUEVA',
            'VENTAS - VER DETALLES',
            //TARIFAS
            'TARIFAS - MOSTRAR TABLA',
            //OPERACIONES
            'OPERACIONES - MOSTRAR TABLA',
            'OPERACIONES - CREAR NUEVO',
            'OPERACIONES - VER DETALLES',
            //CAJAS
            'CAJAS - MOSTRAR TABLA',
            'CAJAS - ABRIR CAJA',
            'CAJAS - CERRAR CAJA',
            //ESTADISTICAS
            'ESTADISTICAS - MOSTRAR TABLA GENERAL',
            'ESTADISTICAS - MOSTRAR TABLA LOCALES',
            'ESTADISTICAS - LOGS DE USUARIOS',


        ];

        foreach($permisos as $permiso)
        {
            Permission::create(['name' => $permiso]);
        }
    }
}
