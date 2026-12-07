
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Crear Usuario</h4>

            <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">
                Volver
            </a>
        </div>

        <div class="card-body">

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="row">

                    <!-- NOMBRE -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name"
                            class="form-control"
                            value="{{ old('name') }}" required>
                    </div>

                    <!-- APELLIDO -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido"
                            class="form-control"
                            value="{{ old('apellido') }}" required>
                    </div>

                    <!-- CÉDULA -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cédula</label>
                        <input type="text" name="cedula"
                            class="form-control"
                            value="{{ old('cedula') }}">
                    </div>

                    <!-- DIRECCIÓN -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion"
                            class="form-control"
                            value="{{ old('direccion') }}">
                    </div>

                    <!-- EMAIL -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="{{ old('email') }}" required>
                    </div>
                    <!-- CONTRASEÑA -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password"
                            class="form-control"
                            required minlength="8">
                    </div>

                    <!-- ROL -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rol</label>

                        <select name="role_id" id="role_id"
                            class="form-select" required>

                            <option value="">Seleccione un rol</option>

                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    data-nombre="{{ $role->nombre }}"
                                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->nombre }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <!-- INSTITUCIÓN -->
                    <div class="col-md-6 mb-3"
                        id="institucion-container"
                        style="display: none;">

                        <label class="form-label">
                            Institución a la que pertenece
                        </label>

                        <select name="idInstitucion"
                            id="idInstitucion"
                            class="form-select">

                            <option value="">Seleccione una institución</option>

                            @foreach($instituciones as $institucion)
                                <option value="{{ $institucion->id }}"
                                    {{ old('idInstitucion') == $institucion->id ? 'selected' : '' }}>
                                    {{ $institucion->codigo }} -
                                    {{ $institucion->nivel_gobierno }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    

                </div>

                <!-- BOTONES -->
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-success">
                        Guardar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const rol = document.getElementById('role_id');
    const contenedor = document.getElementById('institucion-container');
    const institucion = document.getElementById('idInstitucion');

    function verificarRol() {

        const opcion = rol.options[rol.selectedIndex];

        const esExterno = opcion &&
            opcion.dataset.nombre === 'Usuario Externo';

        contenedor.style.display = esExterno ? 'block' : 'none';

        institucion.required = esExterno;

        if (!esExterno) {
            institucion.value = '';
        }
    }

    rol.addEventListener('change', verificarRol);

    verificarRol();

});
</script>

@endsection
