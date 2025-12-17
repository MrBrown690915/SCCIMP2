<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empresas = Empresa::all();

        return view('modulos.empresa.index', compact('empresas'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Empresa $empresa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empresa $empresa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nombre' => 'required',
            'email' => 'required|unique:empresas,email,'.$id,
            'direccion' => 'required',
            'telef' => 'required',
            'cp' => 'required',
            'nit' => 'required|unique:empresas,nit,'.$id,
        ], [
            'nombre.required' => "No se puso el nombre de la Empresa",
            'email.required' => "No se puso el correo de la Empresa",
            'direccion.required' => "No se puso la dirección postal de la Empresa",
            'telef.required' => "No se puso un teléfono o un movil de la Empresa",
            'nit.required' => "No se puso el código NIT (ONAT) de la Empresa",
            'cp.required' => "No se puso el código postal de la Empresa",
            'email.unique' => "Este email ya está regístrado",
            'nit.unique' => "Este Código NIT ya está regístrado",
        ]);

        try {
            DB::beginTransaction();

            $empresa = Empresa::findOrFail($id);
            $empresa->nombre = $validatedData['nombre'];
            $empresa->email = $validatedData['email'];
            $empresa->direccion = $validatedData['direccion'];
            $empresa->telef = $validatedData['telef'];
            $empresa->nit = $validatedData['nit'];
            $empresa->cp = $validatedData['cp'];
            $empresa->save();

            DB::commit();
            ActivityLogService::log('Modificación de la Empresa '. $empresa->nombre,'Empresas');
        } catch (\Throwable $th) {
            DB::rollBack();
            return to_route('empresa.index')->with('error', 'Errores en la modificación. ' . $th->getMessage());
        }
        return to_route('empresa.index')->with('success', 'Datos de la Entidad modificados con Éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empresa $empresa)
    {
        //
    }
}
