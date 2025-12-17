<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Historico;
use App\Models\Producto;
use App\Models\Persona;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

/*         $buscar = $request->get('buscar');
        $query = Compra::query();

        if ($buscar) {
            $query->where('comprobante', 'like', '%' . $buscar . '%');
        }
 */
        $compras = Compra::with('persona','productos')
                            ->where('estado',1)
                            ->orderBy('fecha', 'asc')
                            ->paginate(10);

        $tcompras = Compra::count();

        return view('modulos.compras.index', compact('compras','tcompras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $provs = Persona::where('tipo', "Proveedor")
                                ->where('estado',1)
                                ->orderBy('nombre', 'asc')->get();

        $tprovs = Persona::where('tipo', "Proveedor")
                        ->where('estado',1)->count();

        $prods = Producto::orderBy('nombre', 'asc')->get();


        return view('modulos.compras.create', compact('provs','tprovs','prods'));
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
            'fecha.required' => "Ingrese la fecha de la Compra",
    //        'precio_venta.required' => "Ingrese el precio con que se va a vender este Producto",
            'total.required' => "Ingrese el Total de la Compra",
            'comprobante.required' => "Ingrese el numero de Comprobante o Factura",
            'persona_id.required' => "Seleccione al Proveedor",
        ]);

        try {
            DB::beginTransaction();

            $arrayProducto_id = $request->get('arrayidProducto');
            $arrayCantidad = $request->get('arrayCantidad');
            $arrayprecCompra = $request->get('arrayprecCompra');
            $arrayprecVenta = $request->get('arrayprecVenta');

            //realizar el llenado
            $sisArray = count($arrayProducto_id);
            $cont = 0;

            $compra = new Compra();
                $compra->fecha = $validatedData['fecha'];
                $compra->total = $validatedData['total'];
                $compra->comprobante = $validatedData['comprobante'];
                $compra->persona_id = $validatedData['persona_id'];
                $compra->empresa_id = Auth::user()->empresa_id;
            $compra->save();

            $hist = new Historico();
                $hist->fecha = $validatedData['fecha'];
                $hist->descripcion = "Compra de Productos y Mercancías a " .$compra->persona->nombre;
                $hist->tipo = "COMPRA";
                $hist->monto = $validatedData['total'];
                $hist->local_id = Auth::user()->local_id;
            $hist->save();

            // llenar la tabla pivote compra-productos
            while($cont < $sisArray){
                $compra->productos()->syncWithoutDetaching([
                    $arrayProducto_id[$cont] => [
                        'cantidad' => $arrayCantidad[$cont],
                        'precio_compra' => $arrayprecCompra[$cont],
                        'precio_venta' => $arrayprecVenta[$cont],
                    ]
                ]);

                // Actualizar el Stock de productos
                $producto = Producto::find($arrayProducto_id[$cont]);
                $stockActual = $producto->stock;
                $stockNuevo = intval($arrayCantidad[$cont]);
                $precioVenta = intval($arrayprecVenta[$cont]);

                DB::table('productos')
                    ->where('id',$producto->id)
                    ->update([
                        'stock' => $stockActual + $stockNuevo,
                        'precio_venta' => $precioVenta,
                        'estado' => 1
                    ]);

                    $cont++;
            }
            ActivityLogService::log('Compra de Productos a '. $compra->persona->nombre .' por un total de '. $compra->total,'Compras');

            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
                return to_route('compras.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return to_route('compras.index')->with('success', 'Compra creada exitosamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $compra = Compra::find($id);
        return view ('modulos.compras.show', compact('compra'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Compra $compra)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Compra $compra)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Compra $compra)
    {
        //
    }
}
