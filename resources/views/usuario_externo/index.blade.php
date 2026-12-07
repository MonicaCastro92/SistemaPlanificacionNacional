@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Listado de Usuarios Externos</h3>

        <a href="{{ route('usuario_externos.create') }}"
           class="btn btn-primary">
            + Asignar Usuario Externo
        </a>
    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-bordered align-middle w-100">

                    <thead class="table-dark">
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Cédula</th>
                            <th>Email</th>
                            <th>Institución</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($usuariosExternos as $usuarioExterno)

                        <tr>

                            <td>
                                {{ $usuarioExterno->user->name }}
                            </td>

                            <td>
                                {{ $usuarioExterno->user->apellido }}
                            </td>

                            <td>
                                {{ $usuarioExterno->user->cedula }}
                            </td>

                            <td>
                                {{ $usuarioExterno->user->email }}
                            </td>

                            <td>
                                {{ $usuarioExterno->institucion->codigo }}
                            </td>

                            <td class="d-flex gap-2">

                                <a href="{{ route('usuario_externos.edit', $usuarioExterno->idUsuarioExterno) }}"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <form action="{{ route('usuario_externos.destroy', $usuarioExterno->idUsuarioExterno) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Eliminar esta relación de Usuario Externo?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No hay usuarios externos registrados
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection