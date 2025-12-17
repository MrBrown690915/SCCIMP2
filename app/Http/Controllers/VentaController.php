<?php

namespace App\Http\Controllers;

use App\Models\Arqueo;
use App\Models\Historico;
use App\Models\Inventario;
use App\Models\Mcaja;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Persona;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $buscar = $request->get('buscar');
        $query = Venta::query();
        if ($buscar) {
            $query->where('comprobante', 'like', '%' . $buscar . '%');
        }

        $localId = Auth::user()->local_id;
        $openArq = Arqueo::whereNull('fecha_cierre')
                         ->where('local_id', $localId)
                         ->first();

        $ventas = $query->with('persona','inventarios')
                            ->where('local_id', Auth::user()->local_id)
                            ->where('estado',1)
                            ->orderBy('fecha', 'asc')
                            ->paginate(10);

        $tventas = Venta::count();
        $tinvs = Inventario::where('local_id', Auth::user()->local_id)
                            ->where('stock', '>', 0)
                            ->count();

        return view('modulos.ventas.index', compact('ventas','tventas','tinvs','openArq'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Persona::where('tipo', "Cliente")
                                ->where('estado',1)
                                ->orderBy('nombre', 'asc')->get();

        $tclients = Persona::where('tipo', "Cliente")
                        ->where('estado',1)->count();

        $prods = Inventario::where('local_id', Auth::user()->local_id)
                                ->where('stock', '>', 0)
                                ->where('estado', 0)
                                ->where('categoria', '=', 'MERCANCIAS PARA LA VENTA')
                                ->orderBy('nombre', 'asc')->get();

        return view('modulos.ventas.create', compact('clients','tclients','prods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'fecha' => 'required',
            'total' => 'required',
            'comprobante' => 'required',
            'persona_id' => 'required',
    //        'precio_venta' => 'required',
        ],[
            'fecha.required' => "Ingrese la fecha de la Venta",
    //        'precio_venta.required' => "Ingrese el precio con que se va a vender este Producto",
            'total.required' => "Ingrese el Total de la Venta",
            'comprobante.required' => "Ingrese el numero de Comprobante o Factura",
            'persona_id.required' => "Seleccione al Cliente",
        ]);

        try {
            DB::beginTransaction();

            $localid = Auth::user()->local_id;

            $venta = new venta();
                $venta->fecha = $validatedData['fecha'];
                $venta->total = $validatedData['total'];
                $venta->comprobante = $validatedData['comprobante'];
                $venta->persona_id = $validatedData['persona_id'];
                $venta->user_id = Auth::user()->id;
                $venta->local_id = Auth::user()->local_id;
            $venta->save();

            $hist = new Historico();
                $hist->fecha = $validatedData['fecha'];
                $hist->descripcion = "Venta de Mercancías en " .Auth::user()->local->nombre;
                $hist->tipo = "VENTA";
                $hist->monto = $validatedData['total'];
                $hist->local_id = Auth::user()->local_id;
            $hist->save();

            $arqueo = Arqueo::whereNull('fecha_cierre')
                                 ->where('local_id', $localid) // Filtrar por local_id
                                 ->first();
                if($arqueo) {
                    $mov = new Mcaja();
                        $mov->tipo = 'INGRESO';
                        $mov->monto = $validatedData['total'];
                        $mov->desc = "Venta de Mercancías ";
                        $mov->arqueo_id = $arqueo->id;
                    $mov->save();
                }

            $arrayProducto_id = $request->get('arrayidProducto');
            $arrayCantidad = $request->get('arrayCantidad');
            $arrayprecVenta = $request->get('arrayprecVenta');

            //realizar el llenado
            $sisArray = count($arrayProducto_id);
            $cont = 0;

            while ($cont < $sisArray) {
                $venta->inventarios()->syncWithoutDetaching([
                    $arrayProducto_id[$cont] => [
                        'cantidad' => $arrayCantidad[$cont],
                        'precio_venta' => $arrayprecVenta[$cont],
                    ]
                ]);

                // Actualizar el Stock de inventarios
                $inv = Inventario::where('local_id', Auth::user()->local_id)
                                ->where('id', $arrayProducto_id[$cont])
                                ->first(); // Obteniendo el inventario correctamente

                if ($inv) { // Verifica que el inventario existe
                    $stockActual = $inv->stock;
                    $stockNuevo = intval($arrayCantidad[$cont]);

                    // Actualiza el stock
                    $inv->update([
                        'stock' => $stockActual - $stockNuevo,
                    ]);
                }

                $cont++;
            }

            ActivityLogService::log('Venta de Productos a '. $venta->persona->nombre .' por un total de '. $venta->total,'Ventas');

            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
                return to_route('ventas.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return to_route('ventas.index')->with('success', 'Venta creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $venta = Venta::find($id);
        return view('modulos.ventas.show', compact('venta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venta $venta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        //
    }
}
