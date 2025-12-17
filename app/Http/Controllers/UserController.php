<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Local;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {

        $buscar = $request->get('buscar');
        $query = User::query();
        if ($buscar) {
            $query->where('name', 'like', '%' . $buscar . '%')
                ->orWhere('ci', 'like', '%' . $buscar . '%');
        }

        $roles = Role::orderBy('name','asc')
                        ->where('name', '!=', 'ADMINISTRADOR')
                        ->get();
        $locales = Local::orderBy('nombre','asc')->get();
        $usuarios = $query->paginate(10);
        $empresas = Empresa::all();

        return view('modulos.usuarios.index', compact('locales','empresas','usuarios','roles'));
    }

    public function store(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);

        $validatedData = $request->validate([
            'ci' => 'required|unique:users,ci|max:11|min:11',
            'name' => 'required',
            'email' => 'required|unique:users',
            'password'=>'required|confirmed',
            'rol' => 'required',
            'local_id' => 'required'
        ],[
            'ci.required' => "Ingrese el Carnet de Identidad",
            'ci.unique' => "Ya ese Carnet de Identidad está regístrado !!!",
            'ci.min'=> "El Carnet de Identidad es de 11 dígitos, Revise",
            'ci.max'=> "El Carnet de Identidad excede los 11 dígitos",
            'name.required' => "Ingrese el Nombre del Usuario",
            'email.required' => "Ingrese un correo electrónico del usuario",
            'password.required' => "Ingrese la Contraseña",
            'password.confirmed'=>'Las contraseñas no coinciden',
            'local_id.required' => "Seleccione el Local",
            'rol.required' => "Seleccione el rol que ocupa",
            'email.unique' => "Ya este Correo está regístrado !!!",
        ]);

        try {
            DB::beginTransaction();

            $usuario = Local::findOrFail($validatedData['local_id']);

            $user = new User();
            $user->ci = $validatedData['ci'];
            $user->name = $validatedData['name'];
            $user->email = $validatedData['email'];
            $user->password = Hash::make($validatedData['password']);
            $user->local_id = $validatedData['local_id'];
            $user->empresa_id = Auth::User()->empresa_id;
            $user->assignRole($validatedData['rol']);
        //    $user->rol = $validatedData['rol'];
            $user->save();

            ActivityLogService::log('Creación del Usuario '. $user->name,'Usuarios');
            DB::commit();//code...
            } catch (\Throwable $th) {

            DB::rollBack();//throw $th;
            return redirect()->route('usuarios.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return redirect()->route('usuarios.index')->with('success', 'USUARIO CREADO');
    }

    public function update(Request $request, $id)
    {
        //$datos = request()->all();
        //return response()->json($datos);

        $validatedData = $request->validate([
            'ci' => 'required|unique:users,ci,'.$id.'|max:11|min:11',
            'name'=>'required',
            'email' => 'required|unique:users,email,'.$id,
            'local_id' => 'required',
            'rol' => 'required',
        ],[
            'ci.required' => "Ingrese el Carnet de Identidad",
            'ci.unique' => "Ya ese Carnet de Identidad está regístrado !!!",
            'ci.min'=> "El Carnet de Identidad no alcanza sus 11 dígitos, Revise",
            'ci.max'=> "El Carnet de Identidad excede los 11 dígitos",
            'name.required'=>'Ingrese el Nombre del Usuario',
            'email.required'=>'Ingrese el Correo Electrónico',
            'email.unique'=>'Ya el Correo Electrónico ha sido registrado por otro Usuario',
            'local_id.required' => "Seleccione el Local",
            'rol.required' => "Seleccione el rol que ocupa",

        ]);

        try {
            DB::beginTransaction();

            $roles = Role::orderBy('name','asc')->get();
            $usuario = Local::findOrFail($validatedData['local_id']);

            $user = User::find($id);
            $user->ci = $validatedData['ci'];
            $user->name = $validatedData['name'];
            $user->email = $validatedData['email'];
            $user->local_id = $validatedData['local_id'];
            $user->empresa_id = Auth::User()->empresa_id;
            $user->syncRoles([$validatedData['rol']]);
            $user->save();

            ActivityLogService::log('Modificación del Usuario '. $user->name,'Usuarios');
            DB::commit();//code...
            } catch (\Throwable $th) {
            DB::rollBack();//throw $th;
            return redirect()->route('usuarios.index')->with('error', 'Errores en la captación. ' . $th->getMessage());
        }
        return redirect()->route('usuarios.index')->with('success', 'USUARIO ACTUALIZADO');
    }

    public function destroy(string $id)
    {

        $message = '';
        $usuario = User::find($id);

        if ($usuario->estado == 1) {
            User::where('id', $usuario->id)
            ->update([
                'estado' => 0
            ]);
            $message = 'USUARIO DESACTIVADO';
        } else {
            User::where('id', $usuario->id)
            ->update([
                'estado' => 1
            ]);
            $message = 'USUARIO RESTAURADO';
        }
        return redirect()->back()->with('success', $message);

    }

}
