@extends('layouts.app')

@section('content')

<div class="container-fluid">
<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Crear Eje</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('ejes.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Código</label>

                <input
                    type="text"
                    name="codigo"
                    class="form-control"
                    placeholder="Ingrese el código del eje"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre</label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    placeholder="Ingrese el nombre del eje"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>

                <textarea
                    name="descripcion"
                    class="form-control"
                    rows="3"
                    placeholder="Ingrese la descripción del eje"
                ></textarea>
            </div>

            <div class="d-flex justify-content-between mt-4">

                <a href="{{ route('ejes.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>

                <button type="submit"
                        class="btn btn-primary">
                    Guardar Eje
                </button>

            </div>

        </form>

    </div>

</div>
</div>

@endsection
