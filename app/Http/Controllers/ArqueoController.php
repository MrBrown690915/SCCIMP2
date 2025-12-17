<?php

namespace App\Http\Controllers;

use App\Models\Arqueo;
use App\Models\Historico;
use App\Models\Mcaja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArqueoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $user = Auth::user();
        $local_id = $user->local_id;

        $ultimoArqueo = Arqueo::where('local_id', $local_id)
                    ->whereNotNull('fecha_cierre')
                    ->latest('fecha_cierre')
                    ->first();

        $monto_inicial = $ultimoArqueo ? $ultimoArqueo->monto_final : 0;

        $openArq =  Arqueo::whereNull('fecha_cierre')->first();

        $arqueos = Arqueo::with('mcajas')->get();
        $arqs = Arqueo::all();

        foreach ($arqueos as $arqueo) {
            $arqueo->t_ings = $arqueo->mcajas->where('tipo', 'INGRESO')->sum('monto');
            $arqueo->t_egs = $arqueo->mcajas->where('tipo', 'EGRESO')->sum('monto');
        }

        return view('modulos.arqueos.index', compact('arqueos', 'openArq','monto_inicial'));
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
        try{

        DB::beginTransaction();

        $arqueo = new Arqueo();
            $arqueo->fecha_apertura = $request->fecha_apertura;
            $arqueo->monto_inicial = $request->monto_inicial;
            $arqueo->monto_final = $request->monto_inicial;
            $arqueo->local_id = Auth::user()->local_id;
            $arqueo->user_id = Auth::user()->id;
        $arqueo->save();

        Historico::create([
            'tipo' => "CAJA",
            'descripcion' =>'Apertura de Caja',
            'monto'=> $request->monto_inicial,
            'fecha'=> $request->fecha_apertura ,
            'local_id' => Auth::user()->local_id
        ]);

        DB::commit();//code...
            } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            // En caso de error inesperado, devolver la información del error
            return redirect()->back()->with('error', 'Errores en la venta. ' . $th->getMessage());
        }
        return redirect()->back()->with('success', 'Caja abierta exitosamente.');
    }

    public function store_fluctuacion(Request $request)
    {
       //$datos = request()->all();
       //return response()->json($datos);

       $validatedData = $request->validate([
            'tipo' => 'required',
            'monto' => 'required|numeric',
            'desc' => 'required',
        ], [
            'monto.required' => "No se puso el monto en el modal de Fluctuación",
            'monto.numeric' => "El monto debe ser un número válido en el modal de Fluctuación",
            'desc.required' => "No se puso la descripción en el modal de Fluctuación",
            'tipo.required' => "No se seleccionó el tipo de Fluctuación",
        ]);

        try {

            DB::beginTransaction();

            $mov = new Mcaja();
                $mov->tipo = $validatedData['tipo'];
                $mov->monto = $validatedData['monto'];
                $mov->desc = $validatedData['desc'];
                $mov->arqueo_id = $request->id;
            $mov->save();

            $arqueo = Arqueo::findOrFail($request->id);
            if ($mov->tipo === 'EGRESO') {
                $arqueo->monto_final -= $mov->monto;

                Historico::create([
                    'tipo' => "CAJA",
                    'descripcion' =>'Ajustes en la Caja, Pagos extras.' . $request->desc,
                    'monto'=> $mov->monto,
                    'fecha'=> $arqueo->fecha_apertura ,
                    'local_id' => Auth::user()->local_id
                ]);

            } else {
                $arqueo->monto_final += $mov->monto;

                Historico::create([
                    'tipo' => "CAJA",
                    'descripcion' =>'Ajustes en la Caja, Cobros extras.'. $request->desc,
                    'monto'=> $mov->monto,
                    'fecha'=> $arqueo->fecha_apertura ,
                    'local_id' => Auth::user()->local_id
                ]);

            }
            $arqueo->save();

            DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            return to_route('arqueos.index')->with('error', 'Movimiento con errores. ' . $th->getMessage());
        }
        return to_route('arqueos.index')->with('success', 'Movimiento registrado exitosamente.');

    }

    public function cierre($id)
    {
        $arqueo = Arqueo::findOrFail($id);
        $cajas = Mcaja::where('arqueo_id', $arqueo->id)->get();

        $arqs = Arqueo::all();
        $arqueos = Arqueo::with('mcajas')->get();
            foreach ($arqueos as $arqueo) {
                $arqueo->t_ings = $arqueo->mcajas->where('tipo', 'INGRESO')->sum('monto');
                $arqueo->t_egs = $arqueo->mcajas->where('tipo', 'EGRESO')->sum('monto');
            }

        $icajas = Mcaja::where('arqueo_id', $arqueo->id)
                        ->where('tipo', 'INGRESO')
                        ->get();

        $ecajas = Mcaja::where('arqueo_id', $arqueo->id)
                        ->where('tipo', 'EGRESO')
                        ->get();

        $Ting = 0;
        $Tgasto = 0;
        $total = 0;

        return view('modulos.arqueos.cierre', compact('arqueo','cajas','total','icajas', 'ecajas', 'Ting','Tgasto'));
    }

    public function store_cierre(Request $request)
    {
    //   $datos = request()->all();
    //   return response()->json($datos);

        try {
            DB::beginTransaction();

            $arqueo = Arqueo::findOrFail($request->id);
                $arqueo->monto_final = $request->monto_final;
                $arqueo->fecha_cierre = $request->fecha_cierre;
            $arqueo->save();

            Historico::create([
                'tipo' => "CAJA",
                'descripcion' =>'Cierre de Caja',
                'monto'=> $request->monto_final,
                'fecha'=> $request->fecha_cierre ,
                'local_id' => Auth::user()->local_id
            ]);

        DB::commit();//code...
        } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            return redirect()->back()->with('error', 'Errores en el Cierre. ' . $th->getMessage());
        }
    return to_route('arqueos.index')->with('success', 'Caja cerrada exitosamente.');


    }

    public function show($id)
    {
        $arqueo = Arqueo::with('mcajas')->findOrFail($id);
        $movs = MCaja::where('arqueo_id',$id)->get();

        $icajas = Mcaja::where('arqueo_id', $arqueo->id)
                        ->where('tipo', 'INGRESO')
                        ->get();

        $ecajas = Mcaja::where('arqueo_id', $arqueo->id)
                        ->where('tipo', 'EGRESO')
                        ->get();

        $Ting = 0;
        $Tgasto = 0;
        return view('modulos.arqueos.show', compact('arqueo','movs','Ting','Tgasto','icajas', 'ecajas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Arqueo $arqueo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try{

        DB::beginTransaction();

        $arqueo = Arqueo::findOrFail($id);
            $arqueo->fecha_apertura = $request->fecha_apertura;
        $arqueo->save();

        DB::commit();//code...
            } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            // En caso de error inesperado, devolver la información del error
            return redirect()->back()->with('error', 'Errores en la venta. ' . $th->getMessage());
        }
        return redirect()->back()->with('success', 'Fecha Modificada exitosamente.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arqueo $arqueo)
    {
        //
    }
}
