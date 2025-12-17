<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index(Request $request)
    {

        $roles = Role::where('name', '!=', 'ADMINISTRADOR')
                ->orderBy('name','asc')->get();

        return view('modulos.roles.index', compact('roles'));
    }

    public function permisos($id)
    {
        $rol = Role::find($id);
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


        return view('modulos.roles.permiso-rol', compact('permisos','rol'));
    }

    public function asignar(Request $request, $id)
    {
        //$datos = request()->all();
        //return response()->json($datos);

        $request->validate([
            'permisos' => 'required|array',
        ],[
            'permisos.required' => "Seleccione al menos un permiso",
        ]);

        try {
            DB::beginTransaction();

            $rol = Role::find($id);
        //    $rol->permissions()->sync($request->input('permisos'));
            $rol->permissions()->sync($request->permisos);

            ActivityLogService::log('Asignación de permiso al Rol '. $rol->name,'Roles');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return redirect()->route('roles.index')->with('success', 'PERMISOS ASIGNADOS.');
    }

}
