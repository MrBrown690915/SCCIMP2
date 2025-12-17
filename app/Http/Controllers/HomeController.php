<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Historico;
use App\Models\Inventario;
use App\Models\User;
use App\Models\Local;
use App\Models\Operacion;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $empresa_id = Auth::check() ? Auth::user()->empresa_id : redirect()->route('login');
        $empresa = Empresa::where('id', $empresa_id)->first();
        $user = Auth::user();

        // Obtener el local del usuario actual
        $local_usuario = Local::find($user->local_id);
        $local_name = $local_usuario->nombre;
        $localId = $local_usuario->id;

        $locales = Local::orderBy('nombre','asc')->where('activo', 1)->get();
        $usuarios = User::orderBy('name','asc')->get();

        $total_local = Local::count();
        $total_users = User::count();

        //datos para graficas
        $compras_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total_monto')
        )->where('tipo', '=', 'COMPRA')
        ->where('estado', 1)
        ->groupBy('mes')
        ->orderBy('mes')
        ->get()
        ->toArray();

        $ventas_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total_monto')
        )->where('tipo', '=', 'VENTA')
        ->where('local_id', $localId)
        ->where('estado', 1)
        ->groupBy('mes')
        ->orderBy('mes')
        ->get()
        ->toArray();

        $operaciones_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total_monto')
        )->where('tipo', '=', 'IMPRESION')
        ->where('local_id', $localId)
        ->where('estado', 1)
        ->groupBy('mes')
        ->orderBy('mes')
        ->get()
        ->toArray();

        $asignaciones_mensuales = Historico::select(
            DB::raw('MONTH(fecha) as mes'),
            DB::raw('SUM(monto) as total_monto')
        )->where('tipo', '=', 'ASIGNACION')
        ->where('local_id', $localId)
        ->where('estado', 1)
        ->groupBy('mes')
        ->orderBy('mes')
        ->get()
        ->toArray();

        $comprasData = array_fill(1, 12, 0);
        foreach ($compras_mensuales as $data){
            $comprasData[$data['mes']] = $data['total_monto'];
        }

        $ventasData = array_fill(1, 12, 0);
        foreach ($ventas_mensuales as $data){
            $ventasData[$data['mes']] = $data['total_monto'];
        }

        $opersData = array_fill(1, 12, 0);
        foreach ($operaciones_mensuales as $data){
            $opersData[$data['mes']] = $data['total_monto'];
        }

        $asignData = array_fill(1, 12, 0);
        foreach ($asignaciones_mensuales as $data){
            $asignData[$data['mes']] = $data['total_monto'];
        }

        $prods = Inventario::where('local_id', $localId)
                            ->whereColumn('stock', '>', 'stock_min')
                            ->count();

        $lowprods = Inventario::where('local_id', $localId)
                            ->whereColumn('stock', '<', 'stock_min')
                            ->count();

        $cerprods = Inventario::where('local_id', $localId)
                            ->where('stock', 0)
                            ->count();


        $productos = Producto::whereColumn('stock', '>', 'stock_min')
                            ->count();

        $lowproductos = Producto::whereColumn('stock', '<', 'stock_min')
                            ->count();

        $cerproductos = Producto::where('stock', 0)
                            ->count();

        //print_r($prods);

        return view('home', compact(
              'empresa',
              'user',
              'local_name',
              'total_local',
              'locales',
              'usuarios',
              'total_users',
              'comprasData',
              'ventasData',
              'opersData',
              'asignData',
              'prods',
              'lowprods',
              'cerprods',
              'productos',
              'lowproductos',
              'cerproductos',
          ));
    }

    public function entrada()
    {
        return view('auth.login');
    }

    public function salida(){
        Session::flush();
        Auth::logout();
        return redirect()->route('entrada');
    }

    public function password($id, $password)
       {
          $user = User::find($id);
          $user->password = Hash::make($password);
          return $user->save();
       }
}
