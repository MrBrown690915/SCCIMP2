<?php

namespace App\Http\Controllers;

use App\Models\Historico;
use App\Models\Local;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReporteController extends Controller
{

    public function historicos(Request $request)
    {

       //return response()->json($request->all());

    $request->validate([
        'startdate' => 'nullable|date',
        'enddate'   => 'nullable|date|after_or_equal:startdate',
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

            $historicos = (clone $datequery)
                ->orderBy('fecha', 'desc')
                ->get(); // todos para imprimir
    // $start = $request->startdate;
    // $end = $request->enddate;

    //     $historicos = Historico::query()
    //         ->when($start, fn($q) => $q->where('fecha', '>=', $start))
    //         ->when($end, fn($q) => $q->where('fecha', '<=', $end))
    //         ->where('local_id', $localid)
    //         ->orderBy('fecha')
    //         ->get();

    return view('modulos.reportes.historicos', compact('historicos', 'start', 'end'));

    }

    public function histlocal(Request $request)
    {

    $request->validate([
        'startdate' => 'nullable|date',
        'enddate'   => 'nullable|date|after_or_equal:startdate',
    ], [
        'enddate.after_or_equal' => 'La fecha final debe ser igual o mayor que la fecha inicial',
    ]);

    $localid = Auth::user()->local_id;

    $local_usuario = Local::find($localid);
    $local = $local_usuario->nombre;

    $start = $request->startdate;

    $end = $request->enddate;

    $historicos = Historico::query()
        ->when($start, fn($q) => $q->where('fecha', '>=', $start))
        ->when($end, fn($q) => $q->where('fecha', '<=', $end))
        ->where('local_id', $localid)
        ->orderBy('fecha')
        ->get();

    return view('modulos.reportes.locales', compact('historicos', 'start', 'end', 'local'));

    }


}
