<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Medida;
use App\Models\Producto;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');
        $query = Producto::query();
        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('codigo', 'like', '%' . $buscar . '%');
        }

        $productos = $query->with('categoria','medida')->paginate(10);
        $tprods = Producto::count();

        return view('modulos.productos.index', compact('productos','tprods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $medidas = Medida::orderBy('nombre','asc')->get();
        $categorias = Categoria::orderBy('nombre','asc')->get();

        return view('modulos.productos.create', compact('medidas','categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request);

        $validatedData = $request->validate([
            'codigo' => 'required|unique:productos,codigo',
            'nombre' => 'required|unique:productos,nombre',
            'descripcion' => 'nullable',
            'stock' => 'required',
            'stock_min' => 'required',
            'precio_venta' => 'required',
            'categoria_id' => 'required',
            'medida_id' => 'required',
        ],[
            'codigo.required' => "Ingrese el Código del Producto",
            'codigo.unique' => "Ya ese Código está regístrado !!!",
            'nombre.required' => "Ingrese el Nombre del Producto",
            'stock.required' => "Ingrese la cantidad del Producto existente en Almacén",
            'stock_min.required' => "Ingrese la cantidad mínima del Producto permitida en Almacén",
            'precio_venta.required' => "Ingrese el Precio de la venta del Producto",
            'medida_id.required' => "Ingrese la Unidad de Medida del Producto",
            'categoria_id.required' => "Ingrese la Categoría del Producto",

            ]);

            try {

                DB::beginTransaction();

                $producto = new Producto();

                $producto->codigo = $validatedData['codigo'];
                $producto->nombre = $validatedData['nombre'];
                $producto->descripcion = $request->descripcion;
                $producto->stock = $validatedData['stock'];
                $producto->stock_min = $validatedData['stock_min'];
                $producto->precio_venta = $validatedData['precio_venta'];
                    if ($request->stock == 0 ) {
                        $producto->estado = false;
                    } else {
                        $producto->estado = true;
                    }
                $producto->medida_id = $validatedData['medida_id'];
                $producto->categoria_id = $validatedData['categoria_id'];

                $producto->save();

                ActivityLogService::log('Creación de un Producto: '. $producto->nombre,'Productos');
                DB::commit();
            } catch (\Throwable $th) {
                // En caso de error inesperado, devolver la información del error
                DB::rollBack();
                return to_route('productos.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
            }
        return to_route('productos.index')->with('success', 'PRODUCTO CREADO.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $medidas = Medida::orderBy('nombre','asc')->get();
        $categorias = Categoria::orderBy('nombre','asc')->get();
        $producto = Producto::find($id);

        return view('modulos.productos.edit', compact('medidas','categorias','producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //dd($request);
    $validatedData = $request->validate([
        'codigo' => 'required|unique:productos,codigo,'.$id,
        'nombre' => 'required',
        'precio_venta' => 'required',
    ],[
        'codigo.required' => "Ingrese el Código del Producto",
        'codigo.unique' => "Ya ese Código está regístrado !!!",
        'nombre.required' => "Ingrese el Nombre del Producto",
        'precio_venta.required' => "Ingrese el precio de venta del producto",
        ]);

        try {

            DB::beginTransaction();

            $producto = Producto::find($id);
            $producto->codigo = $validatedData['codigo'];
            $producto->nombre = $validatedData['nombre'];
            $producto->stock = $request->stock;
            $producto->stock_min = $request->stock_min;
            $producto->precio_venta = $validatedData['precio_venta'];
            $producto->categoria_id = $request->categoria_id;
            $producto->medida_id = $request->medida_id;

            if ($request->stock == 0 ) {
                $producto->estado = false;
            } else {
                $producto->estado = true;
            }

            $producto->save();

                ActivityLogService::log('Modificación del Producto: '. $producto->nombre,'Productos');
                DB::commit();
        } catch (\Throwable $th) {
                DB::rollBack();
                return to_route('productos.index')->with('error', 'Errores en la modificación. ' . $th->getMessage());
        }
    return to_route('productos.index')->with('success', 'PRODUCTO ACTUALIZADO.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $message = '';
        $producto = Producto::find($id);

        if ($producto->estado == 1) {
            Producto::where('id', $producto->id)
            ->update([
                'estado' => 0
            ]);
            $message = 'PRODUCTO DESACTIVADO';
        } else {
            Producto::where('id', $producto->id)
            ->update([
                'estado' => 1
            ]);
            $message = 'PRODUCTO RESTAURADO';
        }
        return redirect()->back()->with('success', $message);
    }
}
