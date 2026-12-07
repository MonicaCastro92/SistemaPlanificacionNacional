<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Institucion;
use App\Models\UsuarioExterno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function create()
    {
        $roles = Role::all();

        $instituciones = Institucion::where('estado', 'Activo')->get();

        return view('users.create', compact('roles', 'instituciones'));
    }

    public function store(Request $request)
    {
        // Identificar si el rol seleccionado es Usuario Externo
        $esUsuarioExterno = Role::where('id', $request->role_id)
            ->where('nombre', 'Usuario Externo')
            ->exists();

        // Validar los datos
        $reglas = [
            'name' => 'required|string',
            'apellido' => 'required|string',
            'cedula' => 'nullable',
            'direccion' => 'nullable',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:8',
        ];

        // La institución es obligatoria solamente para usuarios externos
        if ($esUsuarioExterno) {
            $reglas['idInstitucion'] = 'required|exists:institucions,id';
        }

        $request->validate($reglas);

        // Guardar usuario y relación institucional
        DB::transaction(function () use ($request, $esUsuarioExterno) {

            $user = User::create([
                'name' => $request->name,
                'apellido' => $request->apellido,
                'cedula' => $request->cedula,
                'direccion' => $request->direccion,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'password' => $request->password,
            ]);

            if ($esUsuarioExterno) {
                UsuarioExterno::create([
                    'user_id' => $user->id,
                    'idInstitucion' => $request->idInstitucion,
                ]);
            }
        });

        return redirect()->route('users.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $users = User::with('role')
            ->when($buscar, function ($query, $buscar) {
                $query->where('name', 'like', "%$buscar%")
                      ->orWhere('apellido', 'like', "%$buscar%")
                      ->orWhere('cedula', 'like', "%$buscar%");
            })
            ->get();

        return view('users.index', compact('users'));
    }

    public function edit($id)
    {
      
    $user = User::findOrFail($id);

    $roles = Role::all();

    $instituciones = Institucion::where('estado', 'Activo')->get();

    $usuarioExterno = UsuarioExterno::where('user_id', $user->id)->first();

    return view('users.edit', compact(
        'user',
        'roles',
        'instituciones',
        'usuarioExterno'
    ));

    }

  
public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $esUsuarioExterno = Role::where('id', $request->role_id)
        ->where('nombre', 'Usuario Externo')
        ->exists();

    $reglas = [
        'name' => 'required',
        'apellido' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role_id' => 'required|exists:roles,id',
        'password' => 'nullable|string|min:8',
    ];

    if ($esUsuarioExterno) {
        $reglas['idInstitucion'] = 'required|exists:institucions,id';
    }

    $request->validate($reglas);

    DB::transaction(function () use ($request, $user, $esUsuarioExterno) {

        $datos = [
            'name' => $request->name,
            'apellido' => $request->apellido,
            'cedula' => $request->cedula,
            'direccion' => $request->direccion,
            'email' => $request->email,
            'role_id' => $request->role_id
        ];

        // Actualizar contraseña solamente si se escribió una nueva
        if ($request->filled('password')) {
            $datos['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($datos);

        if ($esUsuarioExterno) {

            UsuarioExterno::updateOrCreate(
                ['user_id' => $user->id],
                ['idInstitucion' => $request->idInstitucion]
            );

        } else {

            UsuarioExterno::where('user_id', $user->id)->delete();

        }
    });

    return redirect()->route('users.index')
        ->with('success', 'Usuario actualizado correctamente.');
}

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index');
    }
}
