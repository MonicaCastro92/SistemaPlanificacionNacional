<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UsuarioExterno;
use App\Models\User;
use App\Models\Institucion;

class UsuarioExternoController extends Controller
{
    public function index()
    {
        $usuariosExternos = UsuarioExterno::with([
            'user',
            'institucion'
        ])->get();

        return view(
            'usuario_externo.index',
            compact('usuariosExternos')
        );
    }

    public function create()
    {
        $users = User::whereHas('role', function ($query) {
            $query->where('nombre', 'Usuario Externo');
        })->get();

        $instituciones = Institucion::all();

        return view(
            'usuario_externo.create',
            compact('users', 'instituciones')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'idInstitucion' => 'required|exists:institucions,id',
        ]);

        UsuarioExterno::create([
            'user_id' => $request->user_id,
            'idInstitucion' => $request->idInstitucion,
        ]);

        return redirect()->route('usuario_externos.index');
    }

    public function edit(string $id)
    {
        $usuarioExterno = UsuarioExterno::findOrFail($id);

        $users = User::whereHas('role', function ($query) {
            $query->where('nombre', 'Usuario Externo');
        })->get();

        $instituciones = Institucion::all();

        return view(
            'usuario_externo.edit',
            compact(
                'usuarioExterno',
                'users',
                'instituciones'
            )
        );
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'idInstitucion' => 'required|exists:institucions,id',
        ]);

        $usuarioExterno = UsuarioExterno::findOrFail($id);

        $usuarioExterno->update([
            'user_id' => $request->user_id,
            'idInstitucion' => $request->idInstitucion,
        ]);

        return redirect()->route('usuario_externos.index');
    }

    public function destroy(string $id)
    {
        $usuarioExterno = UsuarioExterno::findOrFail($id);

        $usuarioExterno->delete();

        return redirect()->route('usuario_externos.index');
    }
}