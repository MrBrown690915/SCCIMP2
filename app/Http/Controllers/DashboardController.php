<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\User;
use App\Models\Local;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $empresa_id = Auth::check() ? Auth::user()->empresa_id : redirect()->route('login');
        $empresa = Empresa::where('id', $empresa_id)->first();
        $user = Auth::user();

        // Obtener el local del usuario actual
        $local_usuario = Local::find($user->local_id);
        $local_name = $local_usuario->nombre;


        $total_local = Local::count();
        $total_users = User::count();
        $total_roles = Role::count();

        return view('home', compact(
            'empresa',
            'user',
            'locales',
            'local_name',
            'total_local',
            'total_user',
        ));

    }

    public function mantenimiento()
    {
        return view('modulos.mantenimiento.index');
    }

    public function backup(Request $request)
    {
        $request->validate([
            'custom_path' => 'nullable|string',
        ]);

        // Ruta personalizada o por defecto
        $path = $request->input('custom_path') ?? storage_path('app/backups');

        // Datos de conexión
        $db = config('database.connections.mysql');

        // Nombre del archivo
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $sqlPath = $path . '/' . $filename;

        // Crear directorio
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        // Ejecutar mysqldump
        exec(sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            $db['username'],
            $db['password'],
            $db['host'],
            $db['database'],
            $sqlPath
        ));

        // Comprimir a ZIP
        $zip = new \ZipArchive();
        $zipFile = $sqlPath . '.zip';

        if ($zip->open($zipFile, \ZipArchive::CREATE) === TRUE) {
            $zip->addFile($sqlPath, $filename);
            $zip->close();

            // Eliminar SQL original
            unlink($sqlPath);

            // Retornar archivo para descarga
            return response()->download($zipFile)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Error al crear backup');
    }

    public function restoreDatabase(Request $request)
    {
       $datos = request()->all();
       return response()->json($datos);


        $filePath = $request->file('backup_file')->store('backups'); // Guarda el archivo en una carpeta "backups" en el storage

        // Obtiene los valores de configuración de la base de datos
        $databaseName = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');
        $host = env('DB_HOST');

        // Comando para restaurar la base de datos
        $command = "mysql --user={$username} --password={$password} --host={$host} {$databaseName} < " . storage_path("app/{$filePath}");

        // Ejecuta el comando
        system($command);

        return response()->json(['message' => 'La base de datos ha sido restaurada exitosamente.']);
    }
}
