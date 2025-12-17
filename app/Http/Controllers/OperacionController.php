<?php

namespace App\Http\Controllers;

use App\Models\Arqueo;
use App\Models\Operacion;
use App\Models\Local;
use App\Models\Tarifa;
use App\Models\Historico;
use App\Models\Inventario;
use App\Models\Persona;
use App\Models\Categoria;
use App\Models\Mcaja;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OperacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $query = Operacion::query();
        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('operacion', 'like', '%' . $buscar . '%');
        }

        $localId = Auth::user()->local_id;

        $topers = Inventario::where('local_id', $localId)
            ->where('categoria', 'MATERIAL DE IMPRESION')
            ->count();

        $opers = $query->with('tarifa','persona')
                        ->where('local_id',Auth::user()->local_id)
                        ->paginate(10);

        $localId = Auth::user()->local_id;
        $centro = Local::find($localId);

        $openArq = Arqueo::whereNull('fecha_cierre')
                         ->where('local_id', $localId)
                         ->first();

        return view('modulos.operaciones.index', compact('opers','topers','centro','openArq'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $oper = new Operacion();

        $localId = Auth::user()->local_id;

        $inventarios = Inventario::where('local_id', $localId)
                                ->where('estado', 0)
                                ->where('categoria', 'MATERIAL DE IMPRESION')
                                ->get();

        $tinventarios = Inventario::where('local_id', $localId)
            ->where('categoria', 'MATERIAL DE IMPRESION')
            ->count();

        $tarifas = Tarifa::all();
        $clientes = Persona::where('tipo', 'Cliente')
                            ->where('estado', 1)
                            ->orderBy('nombre', 'asc')->get();
        $totalInicial = 0;

        return view('modulos.operaciones.create', compact('oper','inventarios','tinventarios','tarifas','totalInicial','clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);

        $tarifaId = $request->tarifa_id;
        $tarifa = Tarifa::find($tarifaId);

        // Validación de los campos
        $rules = [
            'fecha' => 'required|date|before_or_equal:' . Carbon::today()->toDateString(),
            'precio' => 'required',
            'cliente_id' => 'required',
        ];

        // Si la tarifa es del tipo que requiere cantidad e inventario_id, se añaden a las reglas
        if ($tarifa && (
            strpos($tarifa->nombre, 'Servicio de Timbrado de Hojas') !== false ||
            strpos($tarifa->nombre, 'Impresión a Laser') !== false ||
            strpos($tarifa->nombre, 'Escaneo de Documentos') !== false
        )) {
            $rules['cantidad'] = 'required|integer|min:1'; // Asegurar que cantidad sea requerida y mayor que 0
            $rules['inventario_id'] = 'nullable|exists:inventarios,id'; // Asegurar que inventario_id sea requerido
        }

        // Mensajes de error personalizados
        $messages = [
            'precio.required' => "Usted no ha seleccionado ningún servicio",
            'cliente_id.required' => "Seleccione al cliente por favor",
            'fecha.required' => "Ingrese la fecha por favor",
            'fecha.date' => 'La fecha proporcionada no es válida.',
            'fecha.before_or_equal' => 'La fecha no ha llegado aún.',
            'cantidad.required' => "La cantidad es obligatoria para este servicio.",
            'cantidad.integer' => "La cantidad debe ser un número entero.",
            'cantidad.min' => "La cantidad debe ser al menos 1.",
            'inventario_id.required' => "Seleccione un producto de inventario.",
        ];

        // Validar los datos del request
        $request->validate($rules, $messages);

        try {
            DB::beginTransaction();

                $local_id = Auth::user()->local_id;
                $cimp = Local::where('id', $local_id)->first();

                // Creamos la instancia de Operacion
                $operacion = new Operacion();
                    $operacion->nombre = $tarifa->nombre;
                    $operacion->operacion = $tarifa->operacion;
                    $operacion->importe = $request->precio;
                    $operacion->cantidad = $request->cantidad;
                    $operacion->tiempo = $request->tiempo;
                    $operacion->total = $request->total;
                    $operacion->persona_id = $request->cliente_id;
                    $operacion->fecha = $request->fecha;
                    $operacion->tarifa_id = $tarifaId;
                    $operacion->local_id = Auth::user()->local_id;
                    $operacion->user_id = Auth::user()->id;
                $operacion->save();

                ActivityLogService::log($operacion->nombre.' en '.$cimp->nombre,'Operaciones');

                        //REGISTRO EN ARQUEO DE CAJA
                $arqueo = Arqueo::whereNull('fecha_cierre')
                                 ->where('local_id', $operacion->local_id) // Filtrar por local_id
                                 ->first();

                $mov = new Mcaja();
                    $mov->tipo = "INGRESO";
                    $mov->monto = $request->total;
                    $mov->desc = $tarifa->nombre;
                    $mov->arqueo_id = $arqueo->id;
                $mov->save();

                $arqueo->monto_final = $arqueo->monto_final + $request->total;
                $arqueo->save();

                Historico::create([
                     'local_id' => Auth::user()->local_id,
                     'tipo' => "IMPRESION",
                     'descripcion' => "Impresión de Documentos en " .Auth::user()->local->nombre,
                     'monto'=>$request->total,
                     'fecha'=>$request->fecha,
                ]);

                // Verificar si el inventario_id está habilitado (no null y existe en la base de datos)
                if ($request->has('inventario_id') && $request->inventario_id) {
                    $inventario = Inventario::where('id', $request->inventario_id)->first();

                    // Actualizar el inventario solo si existe
                    if ($inventario) {
                        $inventario->stock -= $operacion->cantidad;
                        $inventario->save();
                    }
                }

                // Redirigir con mensaje de éxito
                DB::commit();//code...
                } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            return to_route('operaciones.index')->with('error', 'Errores en el Servicio. ' . $th->getMessage());
        }
        return to_route('operaciones.index')->with('success', 'Servicio captado exitosamente.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Operacion $operacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Operacion $operacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Operacion $operacion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Operacion $operacion)
    {
        //
    }
}
