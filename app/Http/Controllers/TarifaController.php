<?php

namespace App\Http\Controllers;

use App\Models\Tarifa;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TarifaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $query = Tarifa::query();
        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('operacion', 'like', '%' . $buscar . '%');
        }

        $tarifas = $query->paginate(10);
        return view('modulos.tarifas.index', compact('tarifas'));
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
        $validatedData = $request->validate([
                'nombre' => 'required',
                'operacion' => 'required',
                'precio' => 'required|numeric',
        ],[
                'nombre.required' => "Ingrese el Nombre de la Tarifa",
                'operacion.required' => "Seleccione el Tipo de Servicio a ofrecer",
                'precio.required' => "Ingrese el precio de la Tarifa",
        ]);

        try {
            DB::beginTransaction();

            $tarifa = new Tarifa();
            $tarifa->nombre = $validatedData['nombre'];
            $tarifa->operacion = $validatedData['operacion'];
            $tarifa->precio = $validatedData['precio'];
            $tarifa->save();

            ActivityLogService::log('Creación de una Tarifa: '. $tarifa->nombre,'Tarifas');
            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            return to_route('tarifas.index')->with('error', 'Errores en la creación. ' . $th->getMessage());
        }
        return to_route('tarifas.index')->with('success', 'Tarifa creada exitosamente.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Tarifa $tarifa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tarifa $tarifa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
                'operacion' => 'required',
                'precio' => 'required|numeric',
        ],[
                'operacion.required' => "Seleccione el Tipo de Servicio a ofrecer",
                'precio.required' => "Ingrese el precio de la Tarifa",
        ]);

        try {
            DB::beginTransaction();

            $tarifa = Tarifa::findOrFail($id);
            $tarifa->operacion = $validatedData['operacion'];
            $tarifa->precio = $validatedData['precio'];
            $tarifa->save();

        ActivityLogService::log('Modificación de la Tarifa: '. $tarifa->nombre,'Tarifas');
            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            return to_route('tarifas.index')->with('error', 'Errores en la creación. ' . $th->getMessage());
        }
        return to_route('tarifas.index')->with('success', 'Tarifa actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $message = '';
        $tarifa = Tarifa::findOrFail($id);

        if ($tarifa->estado == 1) {
            Tarifa::where('id', $tarifa->id)
            ->update([
                'estado' => 0
            ]);
            $message = 'Tarifa Eliminada';
        } else {
            Tarifa::where('id', $tarifa->id)
            ->update([
                'estado' => 1
            ]);
            $message = 'Tarifa Restaurada';
        }

        return redirect()->back()->with('success', $message);
    }
}
