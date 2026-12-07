@extends('layouts.app')

@section('content')

<div class="container-fluid">

{{-- ENCABEZADO --}}
<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h3 class="mb-1">Listado de Roles</h3>

        <p class="text-muted mb-0">
            Administración de roles y permisos del sistema
        </p>
    </div>

    <a href="{{ route('roles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i>
        Crear Rol
    </a>

</div>


{{-- BUSCADOR --}}
<form class="mb-3"
      method="GET"
      action="{{ route('roles.index') }}">

    <div class="input-group">

        <input
            type="text"
            class="form-control"
            name="buscar"
            value="{{ request('buscar') }}"
            placeholder="Buscar rol..."
        >

        <button class="btn btn-outline-primary" type="submit">

            <i class="bi bi-search"></i>
            Buscar

        </button>

    </div>

</form>


{{-- TABLA --}}
<div class="card shadow-sm">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-striped table-bordered align-middle mb-0">

                <thead class="table-dark">

                    <tr>

                        <th>Nombre</th>

                        <th>Descripción</th>

                        <th style="width: 280px;">
                            Acciones
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($roles as $role)

                        <tr>

                            {{-- NOMBRE --}}
                            <td>
                                <strong>
                                    {{ $role->nombre }}
                                </strong>
                            </td>


                            {{-- DESCRIPCIÓN --}}
                            <td>
                                {{ $role->descripcion ?? 'Sin descripción' }}
                            </td>


                            {{-- ACCIONES --}}
                            <td>

                                {{-- EDITAR --}}
                                <a href="{{ route('roles.edit', $role->id) }}"
                                   class="btn btn-sm btn-warning">

                                    <i class="bi bi-pencil"></i>
                                    Editar

                                </a>


                                {{-- PERMISOS --}}
                               <a href="{{ route('roles.permisos', $role->id) }}"
                                    class="btn btn-sm btn-primary">
                                        Permisos
                                </a>


                                {{-- ELIMINAR --}}
                                <form
                                    action="{{ route('roles.destroy', $role->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Está seguro de eliminar este rol?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                    >

                                        <i class="bi bi-trash"></i>
                                        Eliminar

                                    </button>

                                </form>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="3"
                                class="text-center text-muted py-4">

                                No existen roles registrados.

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
