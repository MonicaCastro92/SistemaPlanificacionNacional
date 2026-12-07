@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Crear Rol</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('roles.store') }}" method="POST">

            @csrf

            {{-- NOMBRE --}}
            <div class="mb-3">
                <label class="form-label">Nombre</label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    placeholder="Ingrese el nombre del rol"
                    required
                >
            </div>

            {{-- DESCRIPCIÓN --}}
            <div class="mb-3">
                <label class="form-label">Descripción</label>

                <textarea
                    name="descripcion"
                    class="form-control"
                    rows="3"
                    placeholder="Ingrese la descripción del rol"
                ></textarea>
            </div>

            {{-- BOTONES --}}
            <div class="d-flex justify-content-between">

                <a href="{{ route('roles.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>

                <button type="submit"
                        class="btn btn-primary">
                    Crear Rol
                </button>

            </div>

        </form>

    </div>

</div>

</div>

@endsection
