<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ArqueoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClasifController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\HistoricoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\LocalController;
use App\Http\Controllers\MedidaController;
use App\Http\Controllers\OperacionController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TarifaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use App\Models\VInventario;
use Illuminate\Support\Facades\Route;


// Rutas para el Login
Route::get('/home',[HomeController::class,'index'])->name('home');
Route::get('/',[HomeController::class,'entrada'])->name('entrada');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::resource('empresa', EmpresaController::class)->only('index','update')->middleware('can:CONFIGURACION - DATOS EMPRESA');
    Route::resource('locales', LocalController::class)->only('index','store','update','destroy')->middleware('can:CONFIGURACION - LOCALES');
    Route::resource('usuarios', UserController::class)->only('index','store','update','destroy')->middleware('can:CONFIGURACION - USUARIOS');
    Route::resource('roles', RoleController::class)->only('index')->middleware('can:CONFIGURACION - ROLES');
    Route::resource('permisos', PermisoController::class)->only('index')->middleware('can:CONFIGURACION - PERMISOS');
    Route::resource('logs', ActivityLogController::class)->only('index')->middleware('can:ESTADISTICAS - LOGS DE USUARIOS');
    Route::resource('clasificadores', ClasifController::class)->only('index')->middleware('can:PRODUCTOS - CLASIFICADORES');
    Route::resource('categorias', CategoriaController::class)->only('store','update','destroy')->middleware('can:PRODUCTOS - CLASIFICADORES');
    Route::resource('medidas', MedidaController::class)->only('store','update','destroy')->middleware('can:PRODUCTOS - CLASIFICADORES');
    Route::resource('productos', ProductoController::class)->middleware('can:PRODUCTOS - MOSTRAR DATOS');
    Route::resource('operaciones', OperacionController::class)->middleware('can:OPERACIONES - MOSTRAR DATOS');
    Route::resource('compras', CompraController::class)->only('index','create','store','show')->middleware('can:COMPRAS - MOSTRAR DATOS');
    Route::resource('personas', PersonaController::class)->middleware('can:PERSONAS - MOSTRAR DATOS');
    Route::resource('ventas', VentaController::class)->only('index','create','store','show')->middleware('can:VENTAS - MOSTRAR DATOS');
    Route::resource('inventarios', InventarioController::class)->middleware('can:INVENTARIOS - DATOS GENERALES');
    Route::resource('tarifas', TarifaController::class)->only('index','store','update', 'destroy')->middleware('can:OPERACIONES - MOSTRAR TARIFAS');
    Route::resource('historicos', HistoricoController::class)->only('index')->middleware('can:ESTADISTICAS - DATOS GENERALES');
    Route::resource('arqueos', ArqueoController::class)->middleware('can:CAJAS - MOSTRAR DATOS');

    Route::get('/logout',[HomeController::class,'salida'])->name('salida');
});

Route::prefix('roles')->middleware('auth')->group(function(){
    Route::get('/permisos/{id}', [RoleController::class, 'permisos'])->name('roles.permisos')->middleware('can:CONFIGURACION - ASIGNAR PERMISOS A ROLES');
    Route::put('/asignar/{id}', [RoleController::class, 'asignar'])->name('roles.asignar')->middleware('can:CONFIGURACION - ASIGNAR PERMISOS A ROLES');
});

Route::prefix('logs')->middleware('auth')->group(function(){
    Route::get('/usuarios', [ActivityLogController::class, 'users'])->name('logs.usuarios');
    Route::delete('/destroy', [ActivityLogController::class, 'destroy'])->name('logs.destroy');
});

Route::prefix('locales')->middleware('auth')->group(function(){
    Route::get('/inventarios', [LocalController::class, 'locales'])->name('locales.inventarios')->middleware('can:INVENTARIOS - DATOS EN LOCALES');
});

Route::prefix('inventarios')->middleware('auth')->group(function(){
    Route::get('/recepcion/{id}', [InventarioController::class, 'recepcion'])->name('inventarios.recepcion')->middleware('can:INVENTARIOS - RECIBIR MERCANCIA');
});

Route::prefix('registros')->middleware('auth')->group(function(){
    Route::get('/centros', [HistoricoController::class, 'centros'])->name('registros.centros');
});

Route::prefix('historicos')->middleware('auth')->group(function(){
    Route::delete('/destroy', [HistoricoController::class, 'destroy'])->name('historicos.destroy');
});

Route::prefix('sistema')->middleware('auth')->group(function(){
    Route::get('/mantenimiento', [DashboardController::class, 'mantenimiento'])->name('sistema.mantenimiento');
    Route::post('/backup', [DashboardController::class, 'backup'])->name('backup');
    Route::post('/restore', [DashboardController::class, 'restoreDatabase'])->name('sistema.restore');
});

Route::prefix('arqueos')->middleware('auth')->group(function(){
    Route::post('/create_fluctuacion', [ArqueoController::class, 'store_fluctuacion'])->name('arqueos.storefluctuacion')->middleware('auth', 'can:CAJAS - MOSTRAR DATOS');
    Route::post('/create_cierre', [ArqueoController::class, 'store_cierre'])->name('arqueos.storecierre')->middleware('auth', 'can:CAJAS - CERRAR CAJA');
    Route::get('/{id}/cierre', [ArqueoController::class, 'cierre'])->name('arqueos.cierre')->middleware('auth', 'can:CAJAS - CERRAR CAJA');
});

Route::prefix('perfiles')->middleware('auth')->group(function(){
    Route::get('/password/{id}/{password}', [HomeController::class, 'password'])->name('perfil.password');
});

Route::prefix('reportes')->middleware('auth')->group(function(){
//        Route::get('/productos', [ReporteController::class, 'productos'])->name('reporte.productos');
//        Route::get('/personas', [ReporteController::class, 'personas'])->name('reporte.personas');
//        Route::get('/compras', [ReporteController::class, 'compras'])->name('reporte.compras');
//        Route::get('/ventas', [ReporteController::class, 'ventas'])->name('reporte.ventas');
        Route::get('/historicos', [ReporteController::class, 'historicos'])->name('reporte.historicos');
        Route::get('/historicos-locales', [ReporteController::class, 'histlocal'])->name('reporte.historicos.locales');
    });



