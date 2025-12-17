<?php

namespace App\Http\Controllers;

use App\Models\Medida;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:medidas,nombre',
        ],[
            'nombre.required' => "Ingrese el Nombre de la Unidad de Medida",
            'nombre.unique' => "Ya esta medida está regístrada !!!",
        ]);

        try {
            DB::beginTransaction();

            $categoria = new Medida();
            $categoria->nombre = strtoupper($request->nombre);
            $categoria->save();

            ActivityLogService::log('Creación de la Unidad de Medida '. $categoria->nombre,'Clasificadores');

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Errores en la captación. ' . $th->getMessage());
        }

        return redirect()->back()->with('success', 'UNIDAD DE MEDIDA CREADA');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medida $medida)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medida $medida)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:60|unique:medidas,nombre,'.$id,
        ],[
            'nombre.required' => "Ingrese el Nombre de la Unidad",
            'nombre.unique' => "Ya esta unidad está regístrada !!!",
        ]);

        try {

            DB::beginTransaction();

                $categoria = Medida::findOrFail($id);
                $categoria->nombre = strtoupper($request->nombre);
                $categoria->save();

            ActivityLogService::log('Modificación de la Unidad de Medida '. $categoria->nombre,'Clasificadores');

            DB::commit();

        }catch(\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return redirect()->back()->with('success','UNIDAD DE MEDIDA MODIFICADA');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $categoria = Medida::findOrFail($id);
        $categoria->delete();

        ActivityLogService::log('Eliminación de la Unidad de Medida '. $categoria->nombre,'Clasificadores');

        return redirect()->back()->with('success', 'UNIDAD DE MEDIDA ELIMINADA');
    }
}
