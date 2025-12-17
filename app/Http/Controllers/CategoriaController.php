<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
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
            'nombre' => 'required|unique:categorias,nombre',
        ],[
            'nombre.required' => "Ingrese el Nombre de la categoria",
            'nombre.unique' => "Ya esta categoria está regístrada !!!",
        ]);

        try {
            DB::beginTransaction();

            $categoria = new Categoria();
            $categoria->nombre = strtoupper($request->nombre);
            $categoria->save();

            ActivityLogService::log('Creación de la categoría '. $categoria->nombre,'Clasificadores');

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Errores en la captación. ' . $th->getMessage());
        }

        return redirect()->back()->with('success', 'CATEGORÍA CREADA');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:60|unique:categorias,nombre,'.$id,
        ],[
            'nombre.required' => "Ingrese el Nombre de la categoria",
            'nombre.unique' => "Ya esta categoria está regístrada !!!",
        ]);

        try {

            DB::beginTransaction();

                $categoria = Categoria::findOrFail($id);

                $categoria->nombre = strtoupper($request->nombre);
                $categoria->save();

            ActivityLogService::log('Modificación de la categoría '. $categoria->nombre,'Clasificadores');

            DB::commit();

        }catch(\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return redirect()->back()->with('success','CATEGORÍA MODIFICADA');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();

        ActivityLogService::log('Eliminación de la categoría '. $categoria->nombre,'Clasificadores');

        return redirect()->back()->with('success', 'CATEGORÍA ELIMINADA');
    }
}
