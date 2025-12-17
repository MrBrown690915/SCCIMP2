<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $query = Persona::query();

        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('ci', 'like', '%' . $buscar . '%')
                ->orWhere('contrato', 'like', '%' . $buscar . '%');
        }

        if (Auth::user()->getRoleNames()->first() == 'OPERADOR')
            {$personas = $query->where('tipo', 'Cliente')->paginate(10);}
        else
            {$personas = $query->paginate(10);}


        $personas = $query->paginate(10);
        $tpersons = Persona::count();

        return view('modulos.personas.index', compact('personas','tpersons'));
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
            'ci' => 'required|unique:personas,ci|max:11|min:11',
            'nombre' => 'required',
            'direccion' => 'required',
            'tipo' => 'required',
            'razon_social' => 'required',
            'telefono' => 'required',
            'correo' => 'required|unique:personas,correo',
        ],[
            'ci.required' => "Ingrese el Carnet de Identidad",
            'ci.unique' => "Ya ese Carnet de Identidad está regístrado !!!",
            'ci.min'=> "El Carnet de Identidad es de 11 dígitos, Revise",
            'ci.max'=> "El Carnet de Identidad excede los 11 dígitos",
            'nombre.required' => "Ingrese el nombre",
            'direccion.required' => "Ingrese la Dirección Postal",
            'tipo.required' => "Seleccione el Tipo de Persona a captar",
            'razon_social.required' => "Seleccione la razon social de la Persona",
            'telefono.required' => "Ingrese un Teléfono o Movil",
            'correo.required' => "Ingrese el correo electrónico",
            'correo.unique' => "Ya ese Correo está regístrado !!!",
        ]);

        try {
            DB::beginTransaction();

            $persona = new Persona();
                $persona->ci = $validatedData['ci'];
                $persona->nombre = $validatedData['nombre'];
                $persona->direccion = $validatedData['direccion'];

            if (Auth::user()->getRoleNames()->first() == 'OPERADOR')
                {
                    $persona->tipo = 'Cliente';
                }
            else
                {
                    $persona->tipo = $validatedData['tipo'];
                }
                $persona->razon_social = $validatedData['razon_social'];
                $persona->telefono = $validatedData['telefono'];
                $persona->correo = $validatedData['correo'];
                $persona->contrato = $request->contrato;
            $persona->save();

            ActivityLogService::log('Creación de la Persona: '. $persona->nombre,'Personas');
            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
                return to_route('personas.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return to_route('personas.index')->with('success', 'PERSONA CREADA');
    }

    /**
     * Display the specified resource.
     */
    public function show(Persona $persona)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $persona = Persona::find($id);
        return view('modulos.personas.edit', compact('persona'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'ci' => 'required|max:11|min:11|unique:personas,ci,'.$id,
            'nombre' => 'required',
            'direccion' => 'required',
            'tipo' => 'required',
            'razon_social' => 'required',
            'telefono' => 'required',
            'correo' => 'required|unique:personas,correo,'.$id,
        ],[
            'ci.required' => "Ingrese el Carnet de Identidad",
            'ci.unique' => "Ya ese Carnet de Identidad está regístrado !!!",
            'ci.min'=> "El Carnet de Identidad es de 11 dígitos, Revise",
            'ci.max'=> "El Carnet de Identidad excede los 11 dígitos",
            'nombre.required' => "Ingrese el nombre",
            'direccion.required' => "Ingrese la Dirección Postal",
            'tipo.required' => "Seleccione el Tipo de Persona a captar",
            'razon_social.required' => "Seleccione la razon social de la Persona",
            'telefono.required' => "Ingrese un Teléfono o Movil",
            'correo.required' => "Ingrese el correo electrónico",
            'correo.unique' => "Ya ese Correo está regístrado !!!",
        ]);

        try {
            DB::beginTransaction();

            $persona = Persona::findOrFail($id);
                $persona->ci = $validatedData['ci'];
                $persona->nombre = $validatedData['nombre'];
                $persona->direccion = $validatedData['direccion'];

            if (Auth::user()->getRoleNames()->first() == 'OPERADOR')
                {
                    $persona->tipo = 'Cliente';
                }
            else
                {
                    $persona->tipo = $validatedData['tipo'];
                }

                $persona->razon_social = $validatedData['razon_social'];
                $persona->telefono = $validatedData['telefono'];
                $persona->correo = $validatedData['correo'];
                $persona->contrato = $request->contrato;
            $persona->save();

            ActivityLogService::log('Modificación de la Persona: '. $persona->nombre,'Personas');
            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
                return to_route('personas.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return to_route('personas.index')->with('success', 'PERSONA MODIFICADA');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $message = '';
        $persona = Persona::findOrFail($id);

        if ($persona->estado == 1) {
            Persona::where('id', $persona->id)
            ->update([
                'estado' => 0
            ]);
            $message = 'Persona Eliminada';
        } else {
            Persona::where('id', $persona->id)
            ->update([
                'estado' => 1
            ]);
            $message = 'Persona Restaurada';
        }

        return redirect()->back()->with('success', $message);
    }
}
