<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::create(['name' => 'ADMINISTRADOR']);
        $comerc = Role::create(['name' => 'COMERCIAL']);
        $oper = Role::create(['name' => 'OPERADOR']);
        Role::create(['name' => 'CONTABILIDAD']);
        Role::create(['name' => 'USUARIO']);

        Permission::create(['name' => 'CONFIGURACION - DATOS EMPRESA'])->syncRoles($admin);
        Permission::create(['name' => 'CONFIGURACION - LOCALES'])->syncRoles($admin);
        Permission::create(['name' => 'CONFIGURACION - ROLES'])->syncRoles($admin);
        Permission::create(['name' => 'CONFIGURACION - PERMISOS'])->syncRoles($admin);
        Permission::create(['name' => 'CONFIGURACION - ASIGNAR PERMISOS A ROLES'])->syncRoles($admin);
        Permission::create(['name' => 'CONFIGURACION - USUARIOS'])->syncRoles($admin);
        Permission::create(['name' => 'CONFIGURACION - MANTENIMIENTO'])->syncRoles($admin);
        Permission::create(['name' => 'PRODUCTOS - CLASIFICADORES'])->syncRoles($comerc);
        Permission::create(['name' => 'PRODUCTOS - MOSTRAR DATOS'])->syncRoles($comerc);
        Permission::create(['name' => 'PRODUCTOS - CREAR'])->syncRoles($comerc);
        Permission::create(['name' => 'PRODUCTOS - EDITAR'])->syncRoles($comerc);
        Permission::create(['name' => 'PERSONAS - MOSTRAR DATOS'])->syncRoles($comerc,$oper);
        Permission::create(['name' => 'PERSONAS - EDITAR'])->syncRoles($comerc);
        Permission::create(['name' => 'COMPRAS - MOSTRAR DATOS'])->syncRoles($comerc);
        Permission::create(['name' => 'COMPRAS - CREAR'])->syncRoles($comerc);
        Permission::create(['name' => 'COMPRAS - DETALLES'])->syncRoles($comerc);
        Permission::create(['name' => 'INVENTARIOS - DATOS GENERALES'])->syncRoles($comerc);
        Permission::create(['name' => 'INVENTARIOS - DATOS EN LOCALES'])->syncRoles($oper);
        Permission::create(['name' => 'INVENTARIOS - NUEVA ASIGNACION'])->syncRoles($comerc);
        Permission::create(['name' => 'INVENTARIOS - RECIBIR MERCANCIA'])->syncRoles($oper);
        Permission::create(['name' => 'VENTAS - MOSTRAR DATOS'])->syncRoles($oper);
        Permission::create(['name' => 'VENTAS - CREAR'])->syncRoles($oper);
        Permission::create(['name' => 'VENTAS - VER DETALLES'])->syncRoles($oper);
        Permission::create(['name' => 'OPERACIONES - MOSTRAR TARIFAS'])->syncRoles($oper);
        Permission::create(['name' => 'OPERACIONES - MODIFICAR TARIFAS'])->syncRoles($oper);
        Permission::create(['name' => 'OPERACIONES - MOSTRAR DATOS'])->syncRoles($oper);
        Permission::create(['name' => 'OPERACIONES - CREAR'])->syncRoles($oper);
        Permission::create(['name' => 'OPERACIONES - VER DETALLES'])->syncRoles($oper);
        Permission::create(['name' => 'CAJAS - MOSTRAR DATOS'])->syncRoles($oper);
        Permission::create(['name' => 'CAJAS - ABRIR CAJA'])->syncRoles($oper);
        Permission::create(['name' => 'CAJAS - CERRAR CAJA'])->syncRoles($oper);
        Permission::create(['name' => 'ESTADISTICAS - DATOS GENERALES'])->syncRoles($admin,$comerc);
        Permission::create(['name' => 'ESTADISTICAS - DATOS EN LOCALES'])->syncRoles($oper);
        Permission::create(['name' => 'ESTADISTICAS - LOGS DE USUARIOS'])->syncRoles($admin);
    }
}
