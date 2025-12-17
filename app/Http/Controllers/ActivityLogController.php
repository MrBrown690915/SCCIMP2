<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\contracts\View\View;
use Illuminate\Support\Facades\Validator;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $buscar = $request->get('buscar');
        $query = ActivityLog::query();

        if ($buscar) {
            $query->where('accion', 'like', '%' . $buscar . '%')
                    ->orWhere('modulo', 'like', '%' . $buscar . '%');

        }


        $activitylogs = $query->orderBy('created_at','asc')
                    ->paginate(10);

        return view('modulos.logs.index', compact('activitylogs'));
    }

        public function users()
    {
        $userid = Auth::User()->id;
        $activitylogs = ActivityLog::where('user_id',$userid)
                        ->latest()
                        ->get();
        return view('modulos.logs.users', compact('activitylogs'));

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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {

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
        ActivityLog::whereBetween('created_at', [$startDate, $endDate])->delete();

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'Registros eliminados correctamente.');
    }


}
