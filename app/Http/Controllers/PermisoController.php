<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermisoController extends Controller
{
    public function index(Request $request)
    {
        $permisos = Permission::all()->groupBy(function ($permiso) {
            if(stripos($permiso->name, 'CONFIGURACION') !==false) {return 'Configuraciones del Sístema';}
            if(stripos($permiso->name, 'PRODUCTOS') !==false) {return 'Productos en Almacén';}
            if(stripos($permiso->name, 'PERSONAS') !==false) {return 'Clientes y Proveedores';}
            if(stripos($permiso->name, 'COMPRAS') !==false) {return 'Compra de Productos y Mercancías';}
            if(stripos($permiso->name, 'INVENTARIOS') !==false) {return 'Productos y Mercancías en los Locales';}
            if(stripos($permiso->name, 'VENTAS') !==false) {return 'Venta de Mercancías en Locales';}
            if(stripos($permiso->name, 'OPERACIONES') !==false) {return 'Impresión de Documentos en Locales';}
            if(stripos($permiso->name, 'CAJAS') !==false) {return 'Operaciones de Caja en Locales';}
            if(stripos($permiso->name, 'ESTADISTICAS') !==false) {return 'Estadísticas Generales';}
        });

        return view('modulos.permisos.index', compact('permisos'));
    }

}
