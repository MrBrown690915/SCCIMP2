<?php

namespace App\Http\Controllers;

use App\Models\Historico;
use App\Models\Inventario;
use App\Models\Local;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HistoricoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //return response()->json($request->all());
        $totales = 0;
        $montos = 0;
        $cajas = 0;
        $resultado = 0;
        $perPage = 10;

        $locals = Local::where('cimp', 1)
                        ->orWhere('pventa', 1)
                        ->orderBy('nombre', 'asc')
                        ->get();

        $request->validate([
            'startdate' => 'nullable|date',
            'enddate' => 'nullable|date|after_or_equal:startdate',
        ], [
            'enddate.after_or_equal' => 'La fecha final debe ser igual o mayor que la fecha inicial',
        ]);

        $localid = $request->local_id;

        $start = $request->filled('startdate') ? Carbon::parse($request->startdate)->startOfDay() : null;
        $end = $request->filled('enddate') ? Carbon::parse($request->enddate)->endOfDay() : null;

        if ($localid) {
            $datequery = Historico::query()->where('local_id', $localid);
        } else {
            $datequery = Historico::query();
        }

        if ($start && $end) {
            $datequery->whereBetween('fecha', [$start, $end]);
        } elseif ($start) {
            $datequery->where('fecha', '>=', $start);
        } elseif ($end) {
            $datequery->where('fecha', '<=', $end);
        }


        if ($request->boolean('print')) {
            $historicos = (clone $datequery)
                ->orderBy('fecha', 'desc')
                ->get(); // todos para imprimir
        } else {
            $historicos = (clone $datequery)
                ->orderBy('fecha', 'desc')
                ->paginate($perPage)
                ->appends($request->except('print')); // mantener filtros en paginación sin arrastrar "print"
        }

    // Calcular el conteo de ventas y compras en el rango de fechas definido
        $tventas = (clone $datequery)->where('tipo', 'VENTA')->where('estado', 1)->count();
        $tcompras = (clone $datequery)->where('tipo', 'COMPRA')->where('estado', 1)->count();
        $totales = $tventas + $tcompras;

        $ventas = (clone $datequery)->where('tipo', 'VENTA')->where('estado', 1)->sum('monto');
        $compras = (clone $datequery)->where('tipo', 'COMPRA')->where('estado', 1)->sum('monto');
        $montos = $ventas - $compras;

        $tcobros = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Cobro' . '%')->where('estado', 1)->count();
        $tpagos = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Pago' . '%')->where('estado', 1)->count();
        $totcajas = $tcobros + $tpagos;

        $cobros = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Cobro' . '%')->where('estado', 1)->sum('monto');
        $pagos = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Pago' . '%')->where('estado', 1)->sum('monto');
        $cajas = $cobros - $pagos;

        $resultado = $montos + $cajas;

    // Preparar datos para la gráfica

        $ventas_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'VENTA')
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $compras_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'COMPRA')
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $cobros_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'CAJA')
        ->where('descripcion', 'like', '%' . 'Cobro' . '%')
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $pagos_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'CAJA')
        ->where('descripcion', 'like', '%' . 'Pago' . '%')
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $venta_data = array_fill(1, 12, 0);
        foreach($ventas_mensuales as $mes => $data){
            $venta_data[$mes] = $data['total'];
        }

        $compra_data = array_fill(1, 12, 0);
        foreach($compras_mensuales as $mes => $data){
            $compra_data[$mes] = $data['total'];
        }

        $cobro_data = array_fill(1, 12, 0);
        foreach($cobros_mensuales as $mes => $data){
            $cobro_data[$mes] = $data['total'];
        }

        $pago_data = array_fill(1, 12, 0);
        foreach($pagos_mensuales as $mes => $data){
            $pago_data[$mes] = $data['total'];
        }

            $lcimps = Local::where('cimp', 1)
                            ->orWhere('pventa', 1)
                            ->get();

            foreach ($lcimps as $local) {
            //    $total_productos_local = Inventario::where('local_id', $local->id)->count();
                $total_ventas_local = Historico::where('local_id', $local->id)
                                                ->whereBetween('fecha', [$start, $end])
                                                ->where('tipo', '=', 'VENTA')
                                                ->where('estado', 1)
                                                ->sum('monto');

                $total_opers_local = Historico::where('local_id', $local->id)
                                                ->whereBetween('fecha', [$start, $end])
                                                ->where('tipo', '=', 'IMPRESION')
                                                ->where('estado', 1)
                                                ->sum('monto');

                $total_asign_local = Historico::where('local_id', $local->id)
                                                ->whereBetween('fecha', [$start, $end])
                                                ->where('tipo', '=', 'ASIGNACION')
                                                ->where('estado', 1)
                                                ->sum('monto');

                // Contar productos con stock <= stock_min
            //    $productos_bajo_stock = Inventario::where('local_id', $local->id)
            //                        ->whereColumn('stock', '<=', 'stock_min')
            //                        ->count();

            //    $productos_encero = Inventario::where('local_id', $local->id)
            //                        ->where('stock', '=', 0)
            //                        ->count();

                $locales_info[$local->id] = [
                    'local' => $local,
                //    'total_productos' => $total_productos_local,
                    'total_ventas' => $total_ventas_local,
                    'total_serv' => $total_opers_local,
                    'total_asigs' => $total_asign_local,
                //    'total_stock_min' => $productos_bajo_stock, // Nuevo campo
                //    'total_encero' => $productos_encero,
                ];
            }

        if ($request->boolean('print')) {
            return view('modulos.historicos.print', compact( 'historicos','tventas','tcompras','ventas',
                                                            'compras','totales','montos','start','end', 'locals',
                                                            'venta_data', 'compra_data','tcobros','tpagos', 'locales_info',
                                                            'totcajas','cobros','pagos','cajas','cobro_data','pago_data', 'resultado' ));
        }else{
            return view('modulos.historicos.index', compact( 'historicos','tventas','tcompras','ventas',
                                                            'compras','totales','montos','start','end', 'locals',
                                                            'venta_data', 'compra_data','tcobros','tpagos', 'locales_info',
                                                            'totcajas','cobros','pagos','cajas','cobro_data','pago_data', 'resultado' ));
        }
    }

    public function centros(Request $request)
    {
        $totales = 0;
        $montos = 0;
        $cajas = 0;
        $resultado = 0;
        $perPage = 10;
        $localid = Auth::user()->local_id;


        $request->validate([
            'startdate' => 'nullable|date',
            'enddate' => 'nullable|date|after_or_equal:startdate',
        ], [
            'enddate.after_or_equal' => 'La fecha final debe ser igual o mayor que la fecha inicial',
        ]);

        $start = $request->filled('startdate') ? Carbon::parse($request->startdate)->startOfDay() : null;
        $end = $request->filled('enddate') ? Carbon::parse($request->enddate)->endOfDay() : null;

        $datequery = Historico::query();

        if ($start && $end) {
            $datequery->whereBetween('fecha', [$start, $end]);
        } elseif ($start) {
            $datequery->where('fecha', '>=', $start);
        } elseif ($end) {
            $datequery->where('fecha', '<=', $end);
        }

        if ($request->boolean('print')) {
            $historicos = (clone $datequery)
                ->where('local_id', $localid)
                ->orderBy('fecha', 'desc')
                ->get(); // todos para imprimir
        } else {
            $historicos = (clone $datequery)
                ->where('local_id', $localid)
                ->orderBy('fecha', 'desc')
                ->paginate($perPage)
                ->appends($request->except('print')); // mantener filtros en paginación sin arrastrar "print"
        }

        $tventas = (clone $datequery)->where('local_id', $localid)->where('tipo', 'VENTA')->where('estado', 1)->count();
        $ventas = (clone $datequery)->where('local_id', $localid)->where('tipo', 'VENTA')->where('estado', 1)->sum('monto');

        $timpresiones = (clone $datequery)->where('local_id', $localid)->where('tipo', 'IMPRESION')->where('estado', 1)->count();
        $impresiones = (clone $datequery)->where('local_id', $localid)->where('tipo', 'IMPRESION')->where('estado', 1)->sum('monto');

        $tasignaciones = (clone $datequery)->where('local_id', $localid)->where('tipo', 'ASIGNACION')->where('estado', 1)->count();
        $asignaciones = (clone $datequery)->where('local_id', $localid)->where('tipo', 'ASIGNACION')->where('estado', 1)->sum('monto');

        $totales = $tventas + $timpresiones + $tasignaciones;
        $montos = $ventas + $impresiones - $asignaciones;

        $cobros = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Cobro' . '%')->where('estado', 1)->sum('monto');
        $pagos = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Pago' . '%')->where('estado', 1)->sum('monto');
        $cajas = $cobros - $pagos;

        $tcobros = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Cobro' . '%')->where('estado', 1)->count();
        $tpagos = (clone $datequery)->where('tipo', 'CAJA')->where('descripcion', 'like', '%' . 'Pago' . '%')->where('estado', 1)->count();
        $totcajas = $tcobros + $tpagos;

    // Preparar datos para la gráfica

        $ventas_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'VENTA')
        ->where('local_id', $localid)
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $compras_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'ASIGNACION')
        ->where('local_id', $localid)
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $impresiones_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'IMPRESION')
        ->where('local_id', $localid)
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $cobros_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'CAJA')
        ->where('local_id', $localid)
        ->where('descripcion', 'like', '%' . 'Cobro' . '%')
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $pagos_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total'),
        )->where('tipo', '=', 'CAJA')
        ->where('local_id', $localid)
        ->where('descripcion', 'like', '%' . 'Pago' . '%')
        ->where('estado', 1)
        ->whereBetween('fecha', [$start, $end])
        ->groupBy(DB::raw('MONTH(fecha)'))
        ->orderBy('mes')
        ->get()
        ->keyBy('mes')
        ->toArray();

        $venta_data = array_fill(1, 12, 0);
        foreach($ventas_mensuales as $mes => $data){
            $venta_data[$mes] = $data['total'];
        }

        $compra_data = array_fill(1, 12, 0);
        foreach($compras_mensuales as $mes => $data){
            $compra_data[$mes] = $data['total'];
        }

        $impresion_data = array_fill(1, 12, 0);
        foreach($impresiones_mensuales as $mes => $data){
            $impresion_data[$mes] = $data['total'];
        }

        $cobro_data = array_fill(1, 12, 0);
        foreach($cobros_mensuales as $mes => $data){
            $cobro_data[$mes] = $data['total'];
        }

        $pago_data = array_fill(1, 12, 0);
        foreach($pagos_mensuales as $mes => $data){
            $pago_data[$mes] = $data['total'];
        }

        return view('modulos.historicos.centros', compact('historicos','tventas','ventas','timpresiones','cajas','totcajas',
                                    'impresiones','tasignaciones','asignaciones','totales','montos','tcobros','cobros',
                                    'venta_data', 'compra_data', 'impresion_data','cobro_data','pago_data','tpagos','pagos',
                                ));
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
    public function show(Historico $historico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Historico $historico)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Historico $historico)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        //return response()->json($request->all());


        // Validar las fechas recibidas
        $request->validate([
            'start_date' => 'required|date|before:today',
            'end_date' => 'required|date|after_or_equal:start_date|before:today',
        ],[
            'start_date.required' => 'Debe establecer una Fecha Inicial',
            'end_date.required' => 'Debe establecer una Fecha Final',
            'end_date.after_or_equal' => 'La Fecha Final debe ser igual o anterior a la Fecha Inicial',
            'end_date.before' => 'La Fecha Final debe anterior a la Fecha Actual',
            'start_date.before' => 'La Fecha Inicial debe anterior a la Fecha Actual',
        ]);

        $currentYear = Carbon::now()->year;

        if(Carbon::parse($request->input('start_date'))->year >= $currentYear || Carbon::parse($request->input('end_date'))->year >= $currentYear) {
            return redirect()->back()->withErrors(['Las fechas proporcionadas deben ser anteriores al año en curso, rectifique!!!']);
        }

        // Obtener las fechas desde el request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Eliminar los registros en el rango de fechas
        Historico::whereBetween('fecha', [$startDate, $endDate])->delete();

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'Registros eliminados correctamente.');
    }
}
