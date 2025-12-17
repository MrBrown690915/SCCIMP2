<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Producto;
use App\Models\Local;
use App\Models\Categoria;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Models\DetalleInventario;
use App\Models\Historico;
use App\Models\Medida;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\contracts\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $buscar = $request->get('buscar');
        $query = Inventario::query();
        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('codigo', 'like', '%' . $buscar . '%');
        }

        $invs = $query->where('stock', '>', 0)
                        ->orderBy('nombre', 'asc')
                        ->paginate(10);

        $tinvs = Inventario::count();

        $locals = Local::with('inventarios')
                        ->where('cimp', 1)
                        ->orWhere('pventa', 1)
                        ->orderBy('nombre', 'asc')
                        ->get();

        $categorias = Categoria::all();
        $medidas = Medida::all();
        $users = User::all();

        return view('modulos.inventarios.index', compact('invs','tinvs', 'locals','categorias','medidas','users'));
    }


    /**
     * Show the form for creating a new resource.
     */

    public function productos()
    {
        return view('modulos.inventarios.productos');
    }

    public function create()
    {
        $catsIds = [1, 3, 5];
        $inventario = new Inventario();
        $materiales = Producto::where('stock', '>', 0)
                            ->where('estado',1)
                            ->whereIn('categoria_id', $catsIds)
                            ->orderBy('nombre', 'asc')->get();

        $mercancias = Producto::where('stock', '>', 0)
                            ->where('estado',1)
                            ->where('categoria_id',2)
                            ->orderBy('nombre', 'asc')->get();

        $cimps = Local::where('empresa_id',Auth::user()->empresa_id)
                        ->where('cimp', 1)
                        ->where('activo', 1)
                        ->orderBy('nombre', 'asc')->get();

        $puntos = Local::where('empresa_id',Auth::user()->empresa_id)
                        ->where('pventa', 1)
                        ->where('activo', 1)
                        ->orderBy('nombre', 'asc')->get();

        $total_cantidad = 0;
        $total_asig = 0;

        return view('modulos.inventarios.create', compact('materiales', 'mercancias', 'cimps', 'puntos',
                    'total_cantidad', 'total_asig'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    //   $datos = request()->all();
    //   return response()->json($datos);

    $validatedData = $request->validate([
        'fecha' => 'required|date|before_or_equal:' . Carbon::today()->toDateString(),
        'local_id' => 'required',
    ],[
        'local_id.required' => "Seleccione al Centro de Impresión que desea asignar los productos.",
        'fecha.required' => "Ingrese la fecha por favor",
        'fecha.date' => 'La fecha proporcionada no es válida.',
        'fecha.before_or_equal' => 'La fecha no puede ser posterior a hoy.',
        ]);

        try {
            DB::beginTransaction();

            $arrayLocal_id = $request->get('arrayidLocal');
            $arrayProducto_id = $request->get('arrayidProducto');
            $arrayCantidad = $request->get('arrayCantidad');
            $arrayprecVenta = $request->get('arrayprecVenta');
            $arrayMedida = $request->get('arrayMedida');
            $arrayCat = $request->get('arrayCat');
            $arrayCant = $request->get('arrayCant');
            $arrayCod = $request->get('arrayCod');
            $arrayNombre = $request->get('arrayNombre');

            //realizar el llenado
            $sisArray = count($arrayProducto_id);
            $cont = 0;
            $monto = 0;

            // llenar la tabla inventarios y actualizar stock de productos
            while($cont < $sisArray){

                // Crear o actualizar el inventario, sumando al stock existente si ya existe
                $inventario = Inventario::where('codigo', strval($arrayCod[$cont]))
                    ->first();

                    $nuevo_stock = intval($arrayCantidad[$cont]);

                if ($inventario) {
                    // Si el inventario ya existe, se incrementa el stock
                    $inventario->stock += $nuevo_stock; // Sumar al stock existente
                    $inventario->save(); // Guardar cambios
                } else {
                    // Si no existe, crear un nuevo registro

                    $inventario = new Inventario();
                        $inventario->codigo = strval($arrayCod[$cont]);
                        $inventario->nombre = strval($arrayNombre[$cont]);
                        $inventario->stock = intval($arrayCantidad[$cont]);
                        $inventario->precio_venta = intval($arrayprecVenta[$cont]);
                        $inventario->categoria = strval($arrayCat[$cont]);
                        $inventario->medida = strval($arrayMedida[$cont]);
                        $inventario->fecha = $validatedData['fecha'];
                        $inventario->local_id = intval($arrayLocal_id[$cont]);
                        $inventario->user_id = Auth::user()->id;
                    $inventario->save();

                }

                if ($arrayCat[$cont] == "MERCANCIAS PARA LA VENTA") {
                    $monto = $nuevo_stock * intval($arrayprecVenta[$cont]);
                }
                    $hist = new Historico();
                        $hist->fecha = $request->fecha;
                        $hist->descripcion = "Asignación de Productos y Materiales";
                        $hist->tipo = "ASIGNACION";
                        $hist->monto = $monto;
                        $hist->local_id = intval($arrayLocal_id[$cont]);
                    $hist->save();

                // Actualizar el Stock de productos
                    $producto = Producto::find($arrayProducto_id[$cont]);
                        $stockActual = $producto->stock;
                        $stockNuevo = intval($arrayCant[$cont]);

                        DB::table('productos')
                            ->where('id',$producto->id)
                            ->update([
                                'stock' => $stockActual - $stockNuevo,
                            ]);

                    $cont++;
            }

            ActivityLogService::log('Asignacion de Productos a '. $inventario->local->nombre ,'Asignaciones');

            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
                return to_route('inventarios.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return to_route('inventarios.index')->with('success', 'PRODUCTOS ASIGNADOS CON EXITO');



    }

    /**
     * Display the specified resource.
     */
    public function show(Inventario $inventario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventario $inventario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventario $inventario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function recepcion($id)
    {
        $message = '';
        $persona = Inventario::findOrFail($id);

        if ($persona->estado == 1) {
            Inventario::where('id', $persona->id)
            ->update([
                'estado' => 0
            ]);
            $message = 'Producto Aceptado';
        }

        return redirect()->back()->with('success', $message);
    }

}
