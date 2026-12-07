@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 900px;">

<h2 class="mb-4">Asignación de permisos</h2>

<div class="mb-4">
    <label class="form-label fw-bold">Rol seleccionado</label>

    <input type="text"
           class="form-control"
           value="{{ $role->nombre }}"
           readonly>
</div>

<form action="{{ route('roles.update', $role->id) }}" method="POST">

    @csrf
    @method('PUT')
    <input type="hidden" name="nombre" value="{{ $role->nombre }}">
<input type="hidden" name="descripcion" value="{{ $role->descripcion }}">

    {{-- USUARIOS --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Usuarios</h5>

            @foreach([
                'usuarios.consultar' => 'Consultar',
                'usuarios.crear' => 'Crear',
                'usuarios.editar' => 'Editar',
                'usuarios.eliminar' => 'Eliminar'
            ] as $valor => $texto)

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="permiso[]"
                           value="{{ $valor }}"
                           {{ in_array($valor, $permisosSeleccionados) ? 'checked' : '' }}>

                    <label class="form-check-label">
                        {{ $texto }}
                    </label>
                </div>

            @endforeach
        </div>
    </div>

    {{-- ROLES --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Roles</h5>

            @foreach([
                'roles.consultar' => 'Consultar',
                'roles.crear' => 'Crear',
                'roles.editar' => 'Editar',
                'roles.eliminar' => 'Eliminar'
            ] as $valor => $texto)

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="permiso[]"
                           value="{{ $valor }}"
                           {{ in_array($valor, $permisosSeleccionados) ? 'checked' : '' }}>

                    <label class="form-check-label">
                        {{ $texto }}
                    </label>
                </div>

            @endforeach
        </div>
    </div>

    {{-- INSTITUCIONES --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Instituciones</h5>

            @foreach([
                'instituciones.consultar' => 'Consultar',
                'instituciones.crear' => 'Crear',
                'instituciones.editar' => 'Editar',
                'instituciones.eliminar' => 'Eliminar'
            ] as $valor => $texto)

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="permiso[]"
                           value="{{ $valor }}"
                           {{ in_array($valor, $permisosSeleccionados) ? 'checked' : '' }}>

                    <label class="form-check-label">
                        {{ $texto }}
                    </label>
                </div>

            @endforeach
        </div>
    </div>

    {{-- PLANES --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Planes</h5>

            @foreach([
                'planes.consultar' => 'Consultar',
                'planes.registrar' => 'Registrar',
                'planes.editar' => 'Editar'
            ] as $valor => $texto)

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="permiso[]"
                           value="{{ $valor }}"
                           {{ in_array($valor, $permisosSeleccionados) ? 'checked' : '' }}>

                    <label class="form-check-label">
                        {{ $texto }}
                    </label>
                </div>

            @endforeach
        </div>
    </div>

    {{-- VALIDACIÓN --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Validación de Planes</h5>

            @foreach([
                'validacion.consultar' => 'Consultar',
                'validacion.aprobar' => 'Aprobar',
                'validacion.rechazar' => 'Rechazar'
            ] as $valor => $texto)

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="permiso[]"
                           value="{{ $valor }}"
                           {{ in_array($valor, $permisosSeleccionados) ? 'checked' : '' }}>

                    <label class="form-check-label">
                        {{ $texto }}
                    </label>
                </div>

            @endforeach
        </div>
    </div>

    {{-- OBSERVACIONES --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Observaciones</h5>

            @foreach([
                'observaciones.consultar' => 'Consultar',
                'observaciones.registrar' => 'Registrar'
            ] as $valor => $texto)

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="permiso[]"
                           value="{{ $valor }}"
                           {{ in_array($valor, $permisosSeleccionados) ? 'checked' : '' }}>

                    <label class="form-check-label">
                        {{ $texto }}
                    </label>
                </div>

            @endforeach
        </div>
    </div>

    {{-- REPORTES --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Reportes</h5>

            @foreach([
                'reportes.consultar' => 'Consultar',
                'reportes.descargar' => 'Descargar'
            ] as $valor => $texto)

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           name="permiso[]"
                           value="{{ $valor }}"
                           {{ in_array($valor, $permisosSeleccionados) ? 'checked' : '' }}>

                    <label class="form-check-label">
                        {{ $texto }}
                    </label>
                </div>

            @endforeach
        </div>
    </div>

    <div class="mt-4 mb-4">

        <a href="{{ route('roles.index') }}"
           class="btn btn-secondary">
            Volver
        </a>

        <button type="submit"
                class="btn btn-primary">
            Guardar permisos
        </button>

    </div>

</form>
</div>

@endsection
