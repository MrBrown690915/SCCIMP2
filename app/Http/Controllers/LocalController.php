<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Local;
use App\Models\Inventario;
use App\Models\Venta;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LocalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $query = Local::query();
        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('cp', 'like', '%' . $buscar . '%');
        }

        $locales = $query->orderBy('nombre','asc')
                    ->paginate(10);
        $tlocals = Local::count();

        $empresas = Empresa::all();

        return view('modulos.locales.index', compact('locales','empresas','tlocals'));
    }

    public function locales(Request $request)
    {

        $buscar = $request->get('buscar');
        $query = Inventario::query();
        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('codigo', 'like', '%' . $buscar . '%');
        }

        // $empresa_id = Auth::user()->empresa_id;
        // $empresa = Empresa::find($empresa_id);

        $localId = Auth::user()->local_id;
        $centro = Local::find($localId);

        // Obtener los inventarios asignados al local del usuario

        $invs = Inventario::where('local_id', $localId)
                             ->paginate(10);

        $tinvs = $query->where('local_id', $localId)
                            ->count();

        $locals = Local::all();

        return view('modulos.inventarios.locales', compact('invs','tinvs', 'centro','locals'));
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
        'nombre' => 'required|unique:locals',
        'direccion' => 'required',
        'email' => 'required|unique:locals',
        'telef' => 'required',
        'cp' => 'required',
    ],[
        'nombre.required' => "Ingrese el Nombre del Local",
        'direccion.required' => "Ingrese la dirección postal del Local",
        'telef.required' => "Ingrese un teléfono del Local",
        'email.required' => "Ingrese un correo electrónico del Local",
        'cp.required' => "Ingrese el código postal del Local",
        'email.unique' => "Ya este Correo está regístrado !!!",
        'nombre.unique' => "Ya este Local está regístrado !!!",
    ]);

    try {
        DB::beginTransaction();

        if ($request->cimp === 'on') {
            $new_cimp = 1;
        } else {
            $new_cimp = 0;
        }

        if ($request->pventa === 'on') {
            $new_pventa = 1;
        } else {
            $new_pventa = 0;
        }

        $local = new Local();
        $local->nombre = $validatedData['nombre'];
        $local->direccion = $validatedData['direccion'];
        $local->email = $validatedData['email'];
        $local->telef = $validatedData['telef'];
        $local->cp = $validatedData['cp'];
        $local->cimp = $new_cimp;
        $local->pventa = $new_pventa;
        $local->empresa_id = Auth::User()->empresa_id;
        $local->save();

        ActivityLogService::log('Creación del Local '. $local->nombre,'Locales');

        DB::commit();//code...
    } catch (\Throwable $th) {
        DB::rollBack();//throw $th;
        return redirect()->route('locales.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
    }
    return redirect()->route('locales.index')->with('success', 'LOCAL CREADO');


    }

    /**
     * Display the specified resource.
     */
    public function show(Local $local)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Local $local)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
        'nombre' => 'required|unique:locals,nombre,'.$id,
        'direccion' => 'required',
        'email' => 'required|unique:locals,email,'.$id,
        'telef' => 'required',
        'cp' => 'required',
    ],[
        'nombre.required' => "Ingrese el Nombre del Local",
        'direccion.required' => "Ingrese la dirección postal del Local",
        'telef.required' => "Ingrese un teléfono del Local",
        'email.required' => "Ingrese un correo electrónico del Local",
        'cp.required' => "Ingrese el código postal del Local",
        'email.unique' => "Ya este Correo está regístrado !!!",
        'nombre.unique' => "Ya este Local está regístrado !!!",
    ]);

    try {

        DB::beginTransaction();

        if ($request->cimp === 'on') {
            $new_cimp = 1;
        } else {
            $new_cimp = 0;
        }

        if ($request->pventa === 'on') {
            $new_pventa = 1;
        } else {
            $new_pventa = 0;
        }

        $local = Local::find($id);
        $local->nombre = $validatedData['nombre'];
        $local->direccion = $validatedData['direccion'];
        $local->email = $validatedData['email'];
        $local->telef = $validatedData['telef'];
        $local->cp = $validatedData['cp'];
        $local->cimp = $new_cimp;
        $local->pventa = $new_pventa;
        $local->empresa_id = Auth::User()->empresa_id;
        $local->save();

        ActivityLogService::log('Edición del Local '. $local->nombre,'Locales');
        DB::commit();//code...
    } catch (\Throwable $th) {
        DB::rollBack();//throw $th;
        return redirect()->route('locales.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
    }
    return redirect()->route('locales.index')->with('success', 'LOCAL MODIFICADO');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $message = '';
        $local = Local::find($id);

        if ($local->activo == 1) {
            Local::where('id', $local->id)
            ->update([
                'activo' => 0
            ]);
            $message = 'LOCAL DESACTIVADO';
        } else {
            Local::where('id', $local->id)
            ->update([
                'activo' => 1
            ]);
            $message = 'LOCAL RESTAURADO';
        }
        return redirect()->back()->with('success', $message);

    }
}
